<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'sector',
        'type_file',
        'url',
        'service_type',
    ];

    protected $hidden = [
        'updated_at',
        'created_at',
    ];

    protected $appends = [
        'destination_url',
        'image_card_url',
        'custom_image',
    ];

    /**
     * Dapatkan path gambar kustom yang tersimpan (jika ada).
     */
    public function getCustomImageAttribute(): ?string
    {
        if (!empty($this->attributes['image'])) {
            return $this->attributes['image'];
        }

        if (!empty($this->attributes['url']) && str_starts_with($this->attributes['url'], '{')) {
            $json = json_decode($this->attributes['url'], true);
            if (!empty($json['image'])) {
                return $json['image'];
            }
        }

        return null;
    }

    /**
     * Dapatkan URL penuh gambar kartu ilustrasi (termasuk fallback ke aset lokal).
     */
    public function getImageCardUrlAttribute(): string
    {
        $custom = $this->custom_image;
        if ($custom) {
            return asset($custom);
        }

        // Fallback berdasarkan nama bidang / unit kerja
        $sec = strtolower(trim((string) ($this->attributes['sector'] ?? '')));
        if (str_contains($sec, 'sekretariat')) {
            return asset('assets/local/skretariat.png');
        }
        if (str_contains($sec, 'anggaran')) {
            return asset('assets/local/anggaran.png');
        }
        if (str_contains($sec, 'perbendaharaan') || str_contains($sec, 'akuntansi') || str_contains($sec, 'akunting')) {
            return asset('assets/local/akunting.png');
        }
        if (str_contains($sec, 'aset')) {
            return asset('assets/local/aset.png');
        }
        if (str_contains($sec, 'uptd')) {
            return asset('assets/local/uptd.png');
        }

        return asset('assets/local/no-image.svg');
    }

    /**
     * Dapatkan URL tujuan Standar Pelayanan (Link Google Drive / Web atau berkas).
     */
    public function getDestinationUrlAttribute(): string
    {
        if (!empty($this->attributes['url']) && str_starts_with($this->attributes['url'], '{')) {
            $json = json_decode($this->attributes['url'], true);
            if (!empty($json['link'])) {
                $rawLink = $json['link'];
                if ((int) ($this->attributes['type_file'] ?? 0) === 1 && str_starts_with($rawLink, '/')) {
                    return asset($rawLink);
                }
                return $rawLink;
            }
        }

        $rawUrl = $this->attributes['url'] ?? '';

        if ((int) ($this->attributes['type_file'] ?? 0) === 1 && str_starts_with($rawUrl, '/')) {
            return asset($rawUrl);
        }

        return $rawUrl;
    }
}
