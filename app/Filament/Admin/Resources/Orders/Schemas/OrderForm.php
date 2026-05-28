<?php

namespace App\Filament\Admin\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use App\Models\Package;
use Carbon\Carbon;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pesanan')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('order_number')
                                ->label('Nomor Pesanan')
                                ->required()
                                ->unique(ignoreRecord: true)
                                ->maxLength(20)
                                ->disabledOn('edit')
                                ->helperText('Otomatis diisi jika kosong'),
                            Select::make('package_code')
                                ->label('Paket Wedding')
                                ->options(Package::where('is_active', true)->pluck('name', 'code'))
                                ->required()
                                ->searchable()
                                ->reactive()
                                ->afterStateUpdated(function ($state, $set) {
                                    if ($state) {
                                        $package = Package::find($state);
                                        if ($package) {
                                            $set('package_price', $package->price);
                                            $set('total_price', $package->price);
                                        }
                                    }
                                }),
                        ]),
                        Grid::make(2)->schema([
                            TextInput::make('customer_name')
                                ->label('Nama Customer')
                                ->required()
                                ->maxLength(255),
                            TextInput::make('customer_phone')
                                ->label('No. Telepon/WA')
                                ->required()
                                ->maxLength(20),
                        ]),
                        Textarea::make('customer_address')
                            ->label('Alamat Acara')
                            ->rows(2),
                        Grid::make(2)->schema([
                            DatePicker::make('event_date')
                                ->label('Tanggal Acara')
                                ->required()
                                ->rule(function ($component) {
                                    return function (string $attribute, $value, $fail) use ($component) {
                                        $date = Carbon::parse($value)->format('Y-m-d');
                                        $venueType = $component->getContainer()->getComponent('venue_type')?->getState();

                                        // Ambil record yang sedang diedit (null jika create)
                                        $record = $component->getContainer()->getRecord();

                                        $query = Order::whereDate('event_date', $date);
                                        if ($record) {
                                            $query->where('id', '!=', $record->id);
                                        }

                                        $existingOrders = $query->get();
                                        $count = $existingOrders->count();

                                        // Maksimal 2 acara per hari
                                        if ($count >= 2) {
                                            $fail('Tanggal ini sudah penuh (maksimal 2 acara per hari).');
                                            return;
                                        }

                                        // Jika hanya tersisa 1 slot dan venue_type yang dipilih "tenda",
                                        // pastikan acara yang sudah ada bukan tenda
                                        if ($count === 1 && $venueType === 'tenda') {
                                            $existingVenue = $existingOrders->first()->venue_type;
                                            if ($existingVenue === 'tenda') {
                                                $fail('Tidak bisa memesan dua acara tenda di tanggal yang sama.');
                                            }
                                        }
                                    };
                                }),
                            Select::make('status')
                                ->label('Status')
                                ->options([
                                    'pending' => 'Menunggu DP',
                                    'dp_paid' => 'DP Dibayar',
                                    'installment' => 'Cicilan',
                                    'paid' => 'Lunas',
                                    'completed' => 'Selesai',
                                    'cancelled' => 'Dibatalkan',
                                ])
                                ->required()
                                ->default('pending'),
                        ]),
                        Select::make('venue_type')
                            ->label('Jenis Venue')
                            ->options([
                                'gedung' => 'Gedung',
                                'tenda' => 'Tenda',
                            ])
                            ->required()
                            ->reactive(),
                        Grid::make(3)->schema([
                            TextInput::make('package_price')
                                ->label('Harga Paket')
                                ->numeric()
                                ->prefix('Rp')
                                ->required()
                                ->disabled()
                                ->dehydrated(),

                            TextInput::make('total_price')
                                ->label('Total Harga (final)')
                                ->numeric()
                                ->prefix('Rp')
                                ->required()
                                ->disabled()
                                ->dehydrated(),

                            TextInput::make('dp_amount')
                                ->label('DP (harus dibayar)')
                                ->numeric()
                                ->prefix('Rp')
                                ->default(1000000)
                                ->disabled(fn($record) => $record?->payments()->where('type', 'dp')->exists())
                                ->dehydrated(),
                        ]),
                        Textarea::make('notes')
                            ->label('Catatan')
                            ->rows(2),
                        Grid::make(2)->schema([
                            TextInput::make('additional_charge')
                                ->label('Biaya Tambahan')
                                ->numeric()
                                ->prefix('Rp')
                                ->default(0),
                            TextInput::make('charge_description')
                                ->label('Deskripsi Biaya Tambahan')
                                ->maxLength(255),
                        ]),
                        Placeholder::make('payment_summary')
                            ->label('Ringkasan Pembayaran')
                            ->reactive() // <- ini penting
                            ->content(function ($livewire) {
                                $order = $livewire->getRecord();
                                if (!$order) {
                                    return 'Simpan order terlebih dahulu untuk melihat ringkasan pembayaran.';
                                }
                                $totalConfirmed = $order->payments()->where('is_confirmed', true)->sum('amount');
                                $remaining = $order->total_price - $totalConfirmed;
                                return "✅ Total Terkonfirmasi: Rp " . number_format($totalConfirmed, 0, ',', '.') .
                                    "\n⚠️ Sisa Tagihan: Rp " . number_format($remaining, 0, ',', '.');
                            })
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
