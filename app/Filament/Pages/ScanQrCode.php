<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class ScanQrCode extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-qr-code';

    protected static ?string $navigationLabel = 'Scan QR / Barcode';

    protected static string | \UnitEnum | null $navigationGroup = 'Master Data';

    protected static ?string $title = 'Inspeksi & Scan Aset';

    // Menentukan urutan menu di sidebar (angka lebih besar berada di bawah)
    protected static ?int $navigationSort = 4;

    protected string $view = 'filament.pages.scan-qr-code';
}
