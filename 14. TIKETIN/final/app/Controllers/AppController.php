<?php
namespace App\Controllers;

abstract class AppController extends BaseController
{
    protected function actor(): array { return current_user() ?? throw new \DomainException('Silakan login.'); }
    protected function page(string $view, array $data = []): string { return view($view, $data + ['user' => current_user(), 'title' => 'TIKETIN']); }
    protected function action(callable $callback, string $destination)
    {
        try { $message = $callback(); return redirect()->to($destination)->with('success', $message ?: 'Perubahan berhasil disimpan.'); }
        catch (\DomainException $error) { return redirect()->to($destination)->with('error', $error->getMessage()); }
    }
    protected function valid(array $data, array $rules): void
    {
        if (!$this->validateData($data, $rules)) throw new \DomainException(implode(' ', $this->validator->getErrors()));
    }
}
