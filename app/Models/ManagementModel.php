<?php
namespace App\Models;
use CodeIgniter\Model;
use CodeIgniter\Exceptions\PageNotFoundException;
use RuntimeException;
use Throwable;
abstract class ManagementModel extends Model
{
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected array $publicColumns = [];
    protected array $searchColumns = [];
    protected string $salesKey = '';
    public function publicRecord(int $id): ?array { return $this->select($this->publicColumns)->find($id); }
    public function requireRecord(int $id): array
    {
        return $this->publicRecord($id) ?? throw PageNotFoundException::forPageNotFound('Record not found.');
    }
    public function listing(string $query, string $stock = ''): array
    {
        $this->select($this->publicColumns);
        if ($query !== '') {
            $this->groupStart();
            foreach ($this->searchColumns as $i => $column) $i === 0 ? $this->like($column, $query) : $this->orLike($column, $query);
            $this->groupEnd();
        }
        if ($this->table === 'products') {
            $threshold = config('POS')->lowStockThreshold;
            if ($stock === 'out') $this->where('stock_quantity', 0);
            if ($stock === 'low') $this->where('stock_quantity >', 0)->where('stock_quantity <=', $threshold);
            if ($stock === 'ok') $this->where('stock_quantity >', $threshold);
        }
        $rows = $this->orderBy('id', 'DESC')->paginate(10);
        return ['records' => $rows, 'pager' => $this->pager];
    }
    private function accountDeletionReason(int $id, int $actor, int $staffCount): ?string
    {
        if ($this->table !== 'users') return null;
        if ($staffCount <= 1) return 'The last remaining staff account cannot be deleted.';
        if ($id === $actor) return 'You cannot delete your own signed-in account.';
        return null;
    }
    public function deletionReason(int $id, int $actor): ?string
    {
        $reason = $this->accountDeletionReason($id, $actor, $this->table === 'users' ? $this->countAllResults() : 0);
        if ($reason !== null) return $reason;
        return $this->db->table('sales')->where($this->salesKey, $id)->countAllResults() > 0
            ? 'This record has sales references and cannot be deleted. Historical sales must be preserved.' : null;
    }
    public function deletionReasons(array $ids, int $actor): array
    {
        if ($ids === []) return [];
        $staffCount = $this->table === 'users' ? $this->countAllResults() : 0;
        $rows = $this->db->table('sales')->select($this->salesKey)->whereIn($this->salesKey, $ids)
            ->groupBy($this->salesKey)->get()->getResultArray();
        $referenced = array_fill_keys(array_column($rows, $this->salesKey), true);
        $reasons = [];
        foreach ($ids as $id) {
            $reasons[$id] = $this->accountDeletionReason((int) $id, $actor, $staffCount)
                ?? (isset($referenced[$id]) ? 'This record has sales references and cannot be deleted. Historical sales must be preserved.' : null);
        }
        return $reasons;
    }
    public function removeRecord(int $id, int $actor): ?string
    {
        $this->db->transBegin();
        try {
            if ($this->table === 'users') $this->db->query('SELECT id FROM users ORDER BY id FOR UPDATE')->getResultArray();
            $this->requireRecord($id);
            $reason = $this->deletionReason($id, $actor);
            if ($reason !== null) { $this->db->transRollback(); return $reason; }
            if (! $this->delete($id) || ! $this->db->transStatus()) {
                $this->db->transRollback();
                return 'This record could not be deleted. It may now be referenced by a sale. Please refresh and try again.';
            }
            if (! $this->db->transCommit()) throw new RuntimeException('Delete commit failed.');
            return null;
        } catch (Throwable $e) {
            $this->db->transRollback();
            if ($e instanceof PageNotFoundException) throw $e;
            return 'This record could not be deleted. Related sales or a concurrent change may prevent deletion.';
        }
    }
    public function saveRecord(?int $id, array $data): int
    {
        $ok = $id === null ? $this->insert($data) : $this->update($id, $data);
        if ($ok === false) throw new RuntimeException('The record could not be saved.');
        return $id ?? (int) $ok;
    }

    public function lockReference(int $id): bool
    {
        return $this->db->query('SELECT id FROM ' . $this->table . ' WHERE id = ? LOCK IN SHARE MODE', [$id])->getRowArray() !== null;
    }
}
