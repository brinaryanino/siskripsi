<?php

namespace App\Filament\Resources\PengajuanJuduls\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PengajuanJudulForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('mahasiswa_id')
                    ->relationship('mahasiswa', 'name')
                    ->required(),
                Textarea::make('judul_1')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('judul_2')
                    ->columnSpanFull(),
                Textarea::make('judul_3')
                    ->columnSpanFull(),
                Textarea::make('deskripsi')
                    ->required()
                    ->columnSpanFull(),
                Select::make('status')
                    ->options([
            'pending' => 'Pending',
            'ditinjau' => 'Ditinjau',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
        ])
                    ->default('pending')
                    ->required(),
                TextInput::make('judul_diterima')
                    ->numeric(),
                Textarea::make('catatan_revisi')
                    ->columnSpanFull(),
                TextInput::make('dosen_pembimbing_1_id')
                    ->numeric(),
                TextInput::make('dosen_pembimbing_2_id')
                    ->numeric(),
            ]);
    }
}
