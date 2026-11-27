<?php
namespace App\Controllers;
use App\Models\ProductModel;
use App\Models\CustomerModel;
use App\Models\SaleModel;
use App\Libraries\SaleTransaction;
use App\Exceptions\SaleException;
use CodeIgniter\HTTP\RedirectResponse;
class Sales extends BaseController
{
    private function value(string $key): string
    {
        $value = $this->request->getPost($key);
        return is_string($value) ? mb_substr(trim($value), 0, 100) : '';
    }
    private function pendingTokens(): array
    {
        return array_filter(session('sale_tokens') ?? [], static fn ($issued) => is_int($issued) && $issued >= time() - 1800);
    }
    public function new(): string
    {
        $tokens = array_slice($this->pendingTokens(), -9, null, true);
        $token = bin2hex(random_bytes(32)); $tokens[$token] = time(); session()->set('sale_tokens', $tokens);
        return view('sales/create', ['title' => 'Record sale', 'activeNav' => 'sales/new',
            'products' => (new ProductModel())->saleOptions(),
            'customers' => (new CustomerModel())->select('id, full_name')->orderBy('full_name')->orderBy('id')->findAll(),
            'saleToken' => $token, 'errors' => session()->getFlashdata('sale_errors') ?? [],
            'values' => session()->getFlashdata('sale_values') ?? []]);
    }
    public function create(): RedirectResponse
    {
        $data = ['product_id' => $this->value('product_id'), 'quantity' => $this->value('quantity'), 'customer_id' => $this->value('customer_id')];
        $token = $this->value('sale_token'); $tokens = $this->pendingTokens();
        if (! preg_match('/^[a-f0-9]{64}$/D', $token) || ! isset($tokens[$token])) {
            return redirect()->to(site_url('sales/new'))->with('error', 'This sale form has expired or was already submitted. Review the current stock before recording another sale.');
        }
        unset($tokens[$token]); session()->set('sale_tokens', $tokens);
        $idRule = 'required|regex_match[/^[1-9][0-9]{0,9}$/D]|less_than_equal_to[2147483647]';
        $rules = ['product_id' => ['label' => 'Product', 'rules' => $idRule], 'quantity' => ['label' => 'Quantity', 'rules' => $idRule]];
        if ($data['customer_id'] !== '') $rules['customer_id'] = ['label' => 'Customer', 'rules' => $idRule];
        $errors = [];
        if (! $this->validateData($data, $rules)) $errors = $this->validator->getErrors();
        foreach (array_keys($data) as $field) {
            $raw = $this->request->getPost($field);
            if ($raw !== null && ! is_string($raw)) $errors[$field] = 'Choose a valid ' . str_replace('_id', '', $field) . '.';
        }
        if ($errors !== []) return $this->failed($data, $errors);
        try {
            $id = (new SaleTransaction())->record((int) $data['product_id'], (int) $data['quantity'],
                $data['customer_id'] === '' ? null : (int) $data['customer_id'], (int) session('user_id'));
        } catch (SaleException $error) { return $this->failed($data, [$error->field => $error->getMessage()]); }
        return redirect()->to(site_url('sales/' . $id))->with('message', 'Sale recorded. Inventory updated.');
    }
    private function failed(array $values, array $errors): RedirectResponse
    {
        return redirect()->to(site_url('sales/new'))->with('sale_values', $values)->with('sale_errors', $errors);
    }
    public function show(int $id): string
    {
        return view('sales/show', ['title' => 'Transaction details', 'activeNav' => 'sales', 'sale' => (new SaleModel())->detail($id)]);
    }
    public function index(): string
    {
        $filters = []; $errors = [];
        foreach (['q', 'from', 'to'] as $key) {
            $raw = $this->request->getGet($key);
            $filters[$key] = is_string($raw) ? mb_substr(trim($raw), 0, $key === 'q' ? 100 : 10) : '';
            if ($raw !== null && ! is_string($raw)) $errors[$key] = 'Enter a valid filter.';
            if ($key !== 'q' && $filters[$key] !== '') {
                $date = preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/D', $filters[$key])
                    ? \DateTimeImmutable::createFromFormat('!Y-m-d', $filters[$key], new \DateTimeZone(config('App')->appTimezone)) : false;
                if ($date === false || $date->format('Y-m-d') !== $filters[$key] || $raw !== $filters[$key]) $errors[$key] = 'Enter a valid date.';
            }
        }
        if ($filters['from'] !== '' && $filters['to'] !== '' && $filters['from'] > $filters['to']) $errors['to'] = 'End date must be on or after the start date.';
        $data = $errors === [] ? (new SaleModel())->history($filters['q'], $filters['from'], $filters['to'])
            : ['sales' => [], 'pager' => null, 'totals' => ['transactions' => 0, 'revenue' => '0.00']];
        return view('sales/index', $data + $filters + ['title' => 'Sales history', 'activeNav' => 'sales', 'filterErrors' => $errors]);
    }
}
