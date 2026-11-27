<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'guest_name' => ['required', 'string', 'min:2', 'max:100'],
            'phone_or_email' => ['required', 'string', 'min:5', 'max:120'],
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'visit_time' => ['required', 'string', 'max:20'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:20'],
            'seating_area' => ['required', 'string', 'in:Indoor AC,Slow Bar Counter,Teras Taman,Ruang Tenang WFC'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'guest_name.required' => 'Mohon tuliskan nama lengkap Anda.',
            'phone_or_email.required' => 'Nomor WhatsApp atau alamat email wajib diisi agar kami dapat mengirim konfirmasi.',
            'visit_date.required' => 'Pilih tanggal kunjungan Anda.',
            'visit_date.after_or_equal' => 'Tanggal kunjungan tidak boleh di masa lalu.',
            'visit_time.required' => 'Pilih perkiraan jam kedatangan Anda.',
            'guest_count.required' => 'Masukkan jumlah tamu.',
            'guest_count.min' => 'Minimal reservasi untuk 1 tamu.',
            'guest_count.max' => 'Untuk rombongan lebih dari 20 orang, silakan hubungi kami via WhatsApp.',
            'seating_area.in' => 'Pilih area duduk yang tersedia.',
        ];
    }
}
