<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->hasRole(['customer']); // Only customers can create bookings
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'package_id' => 'required|exists:packages,id',
            'start_time' => 'required|date|after_or_equal:now',
            'end_time' => 'required|date|after:start_time',
            'notes' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->start_time && $this->end_time) {
                $start = \Carbon\Carbon::parse($this->start_time);
                $end = \Carbon\Carbon::parse($this->end_time);
                $hours = $start->diffInHours($end);

                // Minimum 1 hour duration
                if ($hours < 1) {
                    $validator->errors()->add(
                        'end_time',
                        'Durasi booking minimal 1 jam.'
                    );
                }
            }
        });
    }

    public function messages()
    {
        return [
            'package_id.required' => 'Silakan untuk memilih salah satu paket yang tersedia.',
            'package_id.exists' => 'Tidak ada paket yang terpilih. Mohon pilih kembali paket anda.',
            'start_time.required' => 'Anda harus memilih waktu pemesanan dimulai.',
            'end_time.required' => 'Anda harus memilih waktu pemesanan berakhir.',
            'start_time.date' => 'Silakan periksa format waktu pemesanan.',
            'end_time.date' => 'Silakan periksa format waktu pemesanan.',
            'start_time.after_or_equal' => 'Silakan pilih waktu pemesanan minimal 1 jam dari sekarang.',
            'end_time.after' => 'Waktu pemesanan berakhir minimal 1 jam dari waktu pemesanan',
        ];
    }
}
