<?php
function rupiah(int $value): string
{
    return 'Rp' . number_format($value, 0, ',', '.');
}
