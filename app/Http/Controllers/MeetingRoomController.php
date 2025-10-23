<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Booking;

class MeetingRoomController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('room')->latest()->get();
        return view('ruang_meeting', compact('bookings'));
    }

    public function create()
    {
        // Ambil unit (instansi) unik dari bookings dan list rooms
        $units = Booking::select('instansi')->distinct()->get();
        $rooms = Room::select('id', 'name')->get();

        return view('ruang_meeting_create', compact('units', 'rooms'));
    }

    public function store(Request $request)
    {
        
    // Validasi input
    $validated = $request->validate([
        'unit' => 'required|string|max:255',
        'ruangan' => 'required|integer|exists:rooms,id',
        'kapasitas' => 'required|integer|min:1',
        'tanggal_rapat' => 'required|date',
        'waktu_mulai' => 'required|date_format:H:i',
        'waktu_selesai' => 'required|date_format:H:i|after:waktu_mulai',
        'jumlah_peserta' => 'required|integer|min:1',
    ], [
        'waktu_selesai.after' => 'Waktu selesai harus lebih besar dari waktu mulai.',
    ]);

    // Ambil data ruangan
    $room = Room::findOrFail($request->ruangan);

    // Validasi kapasitas
    if ($request->jumlah_peserta > $room->capacity) {
        return back()->withErrors([
            'jumlah_peserta' => 'Jumlah peserta tidak boleh melebihi kapasitas ruangan ('.$room->capacity.').'
        ])->withInput();
    }

    // Hitung jenis konsumsi
    $waktuMulai = strtotime($request->waktu_mulai);
    $waktuSelesai = strtotime($request->waktu_selesai);
    $jenisKonsumsi = '-';
    $hargaSatuan = 0;

    if ($waktuMulai < strtotime('11:00') && $waktuSelesai <= strtotime('11:00')) {
        $jenisKonsumsi = 'Snack Siang';
        $hargaSatuan = 20000;
    } elseif ($waktuMulai >= strtotime('11:00') && $waktuSelesai <= strtotime('14:00')) {
        $jenisKonsumsi = 'Makan Siang';
        $hargaSatuan = 30000;
    } elseif ($waktuMulai >= strtotime('14:00') && $waktuSelesai <= strtotime('17:00')) {
        $jenisKonsumsi = 'Snack Sore';
        $hargaSatuan = 20000;
    }

    $nominalKonsumsi = $hargaSatuan * (int)$request->jumlah_peserta;

    // Simpan booking baru
    Booking::create([
        'room_id' => $room->id,
        'instansi' => $request->unit,
        'nama_pemesan' => $request->nama_pemesan ?? 'richo1',
        'email_pemesan' => $request->email_pemesan ?? 'default@example.com',
        'tanggal' => $request->tanggal_rapat,
        'waktu_mulai' => $request->waktu_mulai,
        'waktu_selesai' => $request->waktu_selesai,
        'jumlah_peserta' => $request->jumlah_peserta,
        'keperluan' => $request->keperluan ?? 'Rapat',
        'status' => 'pending',
    ]);

    // Redirect ke halaman utama (index)
    return redirect()
        ->route('ruang-meeting')
        ->with('success', "Pemesanan berhasil! Jenis konsumsi: $jenisKonsumsi, total: Rp " . number_format($nominalKonsumsi, 0, ',', '.'));


    }

    public function pengajuan_perangkat()
    {
        return view('pengajuan_perangkat');
    }

    

    // AJAX: Ambil kapasitas ruangan
    public function getRoomCapacity($id)
    {
        $room = Room::find($id);
        if ($room) {
            return response()->json(['capacity' => (int)$room->capacity]);
        }
        return response()->json(['capacity' => 0]);
    }
}
