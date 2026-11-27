<?php
namespace App\Controllers;
use App\Libraries\ImageUploads;
use App\Models\ManagementModel;
use CodeIgniter\HTTP\RedirectResponse;
use Throwable;
abstract class ManagementController extends BaseController
{
    protected string $section;
    protected string $singular;
    protected string $modelClass;
    protected array $fields;
    protected ?string $imageField = null;
    protected ?string $imageFolder = null;
    protected function records(): ManagementModel { return new $this->modelClass(); }
    private function context(array $data = []): array
    {
        return array_merge(['title' => ucfirst($this->section), 'activeNav' => $this->section,
            'section' => $this->section, 'singular' => $this->singular, 'fields' => $this->fields,
            'imageField' => $this->imageField, 'imageFolder' => $this->imageFolder, 'liveManagement' => true], $data);
    }
    private function text(string $field): string
    {
        $value = $this->request->getPost($field);
        return is_string($value) ? ($field === 'password' ? $value : trim($value)) : '';
    }
    public function index(): string
    {
        $q = $this->request->getGet('q'); $stock = $this->request->getGet('stock');
        $q = is_string($q) ? mb_substr(trim($q), 0, 100) : '';
        $stock = is_string($stock) && in_array($stock, ['ok', 'low', 'out'], true) ? $stock : '';
        $model = $this->records(); $data = $model->listing($q, $stock);
        $reasons = $model->deletionReasons(array_column($data['records'], 'id'), (int) session('user_id'));
        return view($this->section . '/index', $this->context($data + ['q' => $q, 'stock' => $stock, 'deleteReasons' => $reasons]));
    }
    public function new(): string
    {
        return view($this->section . '/form', $this->context(['title' => 'Add ' . $this->singular, 'record' => null]));
    }
    public function edit(int $id): string
    {
        return view($this->section . '/form', $this->context(['title' => 'Edit ' . $this->singular, 'record' => $this->records()->requireRecord($id)]));
    }
    public function show(int $id): string
    {
        $model = $this->records(); $record = $model->requireRecord($id);
        return view($this->section . '/show', $this->context(['title' => ucfirst($this->singular) . ' details', 'record' => $record,
            'deleteReason' => $model->deletionReason($id, (int) session('user_id'))]));
    }
    public function create(): RedirectResponse { return $this->saveRecord(null); }
    public function update(int $id): RedirectResponse { return $this->saveRecord($id); }
    private function failed(?int $id, array $values, array $errors): RedirectResponse
    {
        unset($values['password']);
        return redirect()->to(site_url($this->section . ($id === null ? '/new' : '/' . $id . '/edit')))
            ->with('form_values', $values)->with('form_errors', $errors)->with('form_section', $this->section);
    }
    private function saveRecord(?int $id): RedirectResponse
    {
        $model = $this->records(); $existing = $id === null ? null : $model->requireRecord($id);
        $data = []; $rules = [];
        foreach ($this->fields as $field => $definition) {
            $data[$field] = $this->text($field);
            $rules[$field] = ['label' => $definition['label'], 'rules' => $definition['rules']];
        }
        if ($this->section === 'staff' && $id !== null && $data['password'] === '') unset($rules['password']);
        $errors = [];
        if (! $this->validateData($data, $rules)) $errors = $this->validator->getErrors();
        foreach ($this->fields as $field => $definition) {
            $raw = $this->request->getPost($field);
            if ($raw !== null && ! is_string($raw)) $errors[$field] = 'Enter a valid ' . strtolower($definition['label']) . '.';
        }
        if ($this->section === 'staff') {
            if (str_contains($data['password'], chr(0))) $errors['password'] = 'Password cannot contain null bytes.';
            if (strlen($data['password']) > 72) $errors['password'] = 'Password must not exceed 72 bytes.';
            if (! isset($errors['username']) && $model->usernameExists($data['username'], $id)) $errors['username'] = 'This username is already in use.';
        }
        $file = $this->imageField === null ? null : $this->request->getFile($this->imageField);
        $hasFile = $file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE;
        if ($hasFile) {
            $key = $this->imageField;
            if (! $this->validateData([], [$key => ['label' => ucfirst($key), 'rules' => "uploaded[$key]|max_size[$key,2048]|is_image[$key]|mime_in[$key,image/jpeg,image/png]|max_dims[$key,4096,4096]"]])) $errors = array_merge($errors, $this->validator->getErrors());
        }
        if ($errors !== []) return $this->failed($id, $data, $errors);
        if ($this->section === 'staff') {
            if ($data['password'] === '') unset($data['password']);
            else $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        if (array_key_exists('phone', $data) && $data['phone'] === '') $data['phone'] = null;
        $newImage = null; $uploads = new ImageUploads();
        if ($hasFile) {
            try { $newImage = $uploads->store($file, $this->imageFolder); }
            catch (Throwable $e) { return $this->failed($id, $data, [$this->imageField => 'The image could not be prepared. Please choose a valid JPG or PNG image and try again.']); }
            $data[$this->imageField] = $newImage;
        }
        if ($id === null) $data['created_at'] = date('Y-m-d H:i:s');
        try { $savedId = $model->saveRecord($id, $data); }
        catch (Throwable $e) {
            if ($newImage !== null) $uploads->remove($this->imageFolder, $newImage);
            return $this->failed($id, $data, ['save' => $this->section === 'staff' ? 'The staff member could not be saved. The username may already be in use. Please refresh and try again.' : 'The record could not be saved. It may have changed. Please refresh and try again.']);
        }
        if ($newImage !== null && $existing !== null) $uploads->remove($this->imageFolder, $existing[$this->imageField]);
        if ($this->section === 'staff' && $savedId === (int) session('user_id')) session()->set(['username' => $data['username'], 'full_name' => $data['full_name']]);
        return redirect()->to(site_url($this->section . '/' . $savedId))->with('message', ucfirst($this->singular) . ($id === null ? ' created.' : ' updated.'));
    }
    public function delete(int $id): RedirectResponse
    {
        $model = $this->records(); $record = $model->requireRecord($id);
        $reason = $model->removeRecord($id, (int) session('user_id'));
        if ($reason !== null) return redirect()->to(site_url($this->section))->with('warning', $reason);
        if ($this->imageField !== null) (new ImageUploads())->remove($this->imageFolder, $record[$this->imageField]);
        return redirect()->to(site_url($this->section))->with('message', ucfirst($this->singular) . ' deleted.');
    }
}
