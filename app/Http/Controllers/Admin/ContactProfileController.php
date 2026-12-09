<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactProfileController extends Controller
{
    public function getContactProfile()
    {
        $data = ContactProfile::first();
        return response()->json($data);
    }

    public function index()
    {
        $data = ContactProfile::first();

        if (request()->isMethod('post')) {
            return $this->patch_data(request());
        }

        $socialMedia = [];
        if ($data && $data->social_media) {
            $socialMedia = is_array($data->social_media)
                ? $data->social_media
                : (json_decode($data->social_media, true) ?: []);
        }

        return view('admin.customize.customize_contact_profile', [
            'data' => $data,
            'socialMedia' => $socialMedia,
        ]);
    }

    public function patch_data(Request $request)
    {
        $v = Validator::make($request->all(), [
            'email' => 'required|email|max:150',
            'phone' => 'required|string|max:50',
            'address' => 'required|string|max:500',
            'office_hours' => 'required|string|max:500',
            'location' => 'required|url:http,https|max:1000',
            'instagram' => 'nullable|url:http,https|max:255',
            'facebook' => 'nullable|url:http,https|max:255',
            'twitter' => 'nullable|url:http,https|max:255',
            'youtube' => 'nullable|url:http,https|max:255',
        ], [
            'email.required' => 'Email resmi wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Email maksimal 150 karakter.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.max' => 'Nomor telepon maksimal 50 karakter.',
            'address.required' => 'Alamat kantor wajib diisi.',
            'address.max' => 'Alamat kantor maksimal 500 karakter.',
            'office_hours.required' => 'Jam operasional kantor wajib diisi.',
            'office_hours.max' => 'Jam operasional maksimal 500 karakter.',
            'location.required' => 'Tautan lokasi Google Maps wajib diisi.',
            'location.url' => 'Format tautan Google Maps harus berupa URL valid (https://...).',
            'location.max' => 'Tautan lokasi maksimal 1.000 karakter.',
            'instagram.url' => 'Format URL Instagram harus berupa tautan valid.',
            'facebook.url' => 'Format URL Facebook harus berupa tautan valid.',
            'twitter.url' => 'Format URL Twitter/X harus berupa tautan valid.',
            'youtube.url' => 'Format URL YouTube harus berupa tautan valid.',
        ]);

        if ($v->fails()) {
            return back()->withErrors($v)->withInput();
        }

        try {
            $contact = ContactProfile::first();
            if (!$contact) {
                $contact = new ContactProfile();
            }

            $contact->email = trim($request->input('email'));
            $contact->phone = trim($request->input('phone'));
            $contact->address = strip_tags(trim($request->input('address')));
            $contact->office_hours = strip_tags(trim($request->input('office_hours')));
            $contact->location = trim($request->input('location'));

            $socialMedia = [
                'instagram' => trim($request->input('instagram') ?? ''),
                'facebook'  => trim($request->input('facebook') ?? ''),
                'twitter'   => trim($request->input('twitter') ?? ''),
                'youtube'   => trim($request->input('youtube') ?? ''),
            ];

            $contact->social_media = json_encode($socialMedia, JSON_UNESCAPED_SLASHES);
            $contact->save();

            return redirect()->route('customize.contact.profile')
                ->with('success', 'Kontak dan profil BPKAD berhasil diperbarui.');
        } catch (\Throwable $e) {
            report($e);
            return back()->with('failed', 'Data kontak profil gagal disimpan. Silakan coba lagi.')->withInput();
        }
    }
}
