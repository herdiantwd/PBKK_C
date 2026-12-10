<?php

function rupiah(int|string|null $value): string { return (int) $value === 0 ? 'Gratis' : 'Rp' . number_format((int) $value, 0, ',', '.'); }
function current_user(): ?array
{
    $id = session()->get('user_id');
    return $id ? (new \App\Models\UserModel())->withRole((int) $id) : null;
}
function badge_class(string $status): string
{
    return match ($status) { 'Paid', 'Valid', 'active', 'published' => 'success', 'Pending', 'draft' => 'warning', 'Used' => 'primary', default => 'secondary' };
}
