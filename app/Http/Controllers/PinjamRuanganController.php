<?php

namespace App\Http\Controllers;

use App\Models\PinjamRuangan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Container\Attributes\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PinjamRuanganController extends Controller
{
    /**
     * Display a listing of the users.
     */
    // This method retrieves all room borrowings and returns a view to display them.
    public function index(Request $request)
    {

        $pinjam_ruangans = PinjamRuangan::all();
        return view('pinjam_ruangan.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    // This method returns a view to create a new room borrowing, passing the authenticated user.
    public function create()
    {

        $user = Auth::user();
        return view('pinjam_ruangan.create', compact('user'));
    }

    /**
     * Store a newly created resource in storage.
     */
    // This method validates the request data and creates a new room borrowing, checking for conflicts in the schedule.
    // It also handles the special case of selecting "Satu Hari" (Full Day) and checks if any time slots are already booked.
    public function store(Request $request)
    {
        $request->validate([
            'nama_ruangan' => 'required|string|max:255',
            'user_id' => 'required|integer|exists:users,id',
            'hari' => 'required|string|max:20',
            'tanggal' => 'required|date',
            'jam' => 'required|string|max:255'
        ]);

        $jadwalTerpakai = PinjamRuangan::where('tanggal', $request->tanggal)
            ->where('jam', $request->jam)
            ->where('nama_ruangan', $request->nama_ruangan)
            ->exists();

        // Cek jika jam yang dipilih adalah "Satu Hari"
        if ($request->jam === 'Satu Hari') {
            // Cek apakah salah satu dari dua slot waktu sudah diambil
            $morningBooked = PinjamRuangan::where('tanggal', $request->tanggal)
                ->where('nama_ruangan', $request->nama_ruangan)
                ->where('jam', '07:00-12:00')
                ->exists();
            $afternoonBooked = PinjamRuangan::where('tanggal', $request->tanggal)
                ->where('nama_ruangan', $request->nama_ruangan)
                ->where('jam', '13:00-16:00')
                ->exists();
            if ($morningBooked || $afternoonBooked) {
                return redirect()->back()->withErrors(['jam' => 'Salah satu slot waktu sudah diambil, tidak bisa memilih "Satu Hari".'])->withInput();
            }
        }

        if ($jadwalTerpakai) {
            return redirect()->back()->withErrors(['jam' => 'Jadwal Telah Terpakai Pada Tanggal Tersebut'])->withInput();
        }

        PinjamRuangan::create([
            'nama_ruangan' => $request->nama_ruangan,
            'user_id' => $request->user_id,
            'hari' => $request->hari,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam
        ]);

        return redirect()->route('pinjam_ruangan.index')->with('success', 'Data berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    // This method retrieves a specific room borrowing by ID and returns a view to display its details.
    public function show(PinjamRuangan $pinjam_ruangan)
    {
        return view('pinjam_ruangan.show', compact('pinjam_ruangan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    // This method retrieves a specific room borrowing by ID and returns a view to edit its details, passing the authenticated user.
    // It allows the user to modify the room borrowing details.
    public function edit(PinjamRuangan $pinjam_ruangan)
    {
        $user = Auth::user();
        return view('pinjam_ruangan.edit', compact('pinjam_ruangan', 'user'));
    }

    public function update(Request $request, PinjamRuangan $pinjam_ruangan)
    {

        $request->validate([
            'nama_ruangan' => 'required|string|max:255',
            'user_id' => 'required|integer|exists:users,id',
            'hari' => 'required|string|max:20',
            'tanggal' => 'required|date',
            'jam' => 'required|string|max:255'
        ]);

        $jadwalTerpakai = PinjamRuangan::where('tanggal', $request->tanggal)
            ->where('jam', $request->jam)
            ->where('nama_ruangan', $request->nama_ruangan)
            ->exists();


        if ($jadwalTerpakai) {
            return redirect()->back()->withErrors(['jam' => 'Jadwal Telah Terpakai Pada Tanggal Tersebut'])->withInput();
        }

        $pinjam_ruangan->update([
            'nama_ruangan' => $request->nama_ruangan,
            'user_id' => $request->user_id,
            'hari' => $request->hari,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam
        ]);
        return redirect()->route('pinjam_ruangan.index')->with('success', 'Data Berhasil Diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    // This method deletes a specific room borrowing by ID and redirects back to the index with a success message.
    // It allows the user to remove a room borrowing from the system.
    public function destroy(PinjamRuangan $pinjam_ruangan)
    {
        $pinjam_ruangan->delete();
        return redirect()->route('pinjam_ruangan.index')->with('success', 'Data berhasil dihapus');
    }

    /**
     * Display the available rooms for booking.
     */
    // This method retrieves the available rooms for booking and returns a view to display them.
    // It checks the availability of the room "Ruang Ki Hadjar Dewantara" for the specified date and time slots.
    public function roomsA(Request $request)
    {
        // Check if a date is provided in the request; otherwise, use today's date
        $tanggal = $request->input('tanggal') ? Carbon::parse($request->input('tanggal'))->toDateString() : Carbon::now('Asia/Jakarta')->toDateString();

    // Define the time slots
        $timeSlots = [
            'morning' => '07:00-12:00',
            'afternoon' => '13:00-16:00',
            'full_day' => 'Satu Hari'
        ];
        // Get all bookings for the room and date
        $bookings = PinjamRuangan::where('nama_ruangan', 'Ruang Ki Hadjar Dewantara')
            ->where('tanggal', $tanggal)
            ->get();
        // Check availability status for each schedule type
        $morningBooked = $bookings->where('jam', $timeSlots['morning'])->isNotEmpty();
        $afternoonBooked = $bookings->where('jam', $timeSlots['afternoon'])->isNotEmpty();
        $fullDayBooked = $bookings->where('jam', $timeSlots['full_day'])->isNotEmpty();
        // Determine the status for the icon
        $isFullyBooked = ($fullDayBooked || ($morningBooked && $afternoonBooked));
        $iconColor = 'text-green-500'; // Default to green
        // Set icon color based on conditions
        if ($fullDayBooked) {
            $iconColor = 'text-red-500'; // Full day booked
        } elseif ($morningBooked && $afternoonBooked) {
            $iconColor = 'text-red-500'; // Both morning and afternoon booked
        } elseif ($morningBooked || $afternoonBooked) {
            $iconColor = 'text-green-500'; // Only one of the slots booked
        }

    // Get paginated bookings for display
        $pinjam_ruangans = PinjamRuangan::where('nama_ruangan', 'Ruang Ki Hadjar Dewantara')
            ->where('tanggal', $tanggal)
            ->orderBy('jam')
            ->paginate(10)
            ->appends(['tanggal' => $tanggal]);


        return view('pinjam_ruangan.ruangan_A', compact('pinjam_ruangans', 'iconColor','morningBooked', 'afternoonBooked', 'fullDayBooked', 'isFullyBooked'));
    }

    /**
     * Display the available rooms for booking.
     */
    // This method retrieves the available rooms for booking and returns a view to display them.
    // It checks the availability of the room "Ruang R.A.Kartini" for the specified date and time slots.
    public function roomsB(Request $request)
    {
       // Check if a date is provided in the request; otherwise, use today's date
        $tanggal = $request->input('tanggal') ? Carbon::parse($request->input('tanggal'))->toDateString() : Carbon::now('Asia/Jakarta')->toDateString();

    // Define the time slots
        $timeSlots = [
            'morning' => '07:00-12:00',
            'afternoon' => '13:00-16:00',
            'full_day' => 'Satu Hari'
        ];
        // Get all bookings for the room and date
        $bookings = PinjamRuangan::where('nama_ruangan', 'Ruang R.A.Kartini')
            ->where('tanggal', $tanggal)
            ->get();
        // Check availability status for each schedule type
        $morningBooked = $bookings->where('jam', $timeSlots['morning'])->isNotEmpty();
        $afternoonBooked = $bookings->where('jam', $timeSlots['afternoon'])->isNotEmpty();
        $fullDayBooked = $bookings->where('jam', $timeSlots['full_day'])->isNotEmpty();
        // Determine the status for the icon
        $isFullyBooked = ($fullDayBooked || ($morningBooked && $afternoonBooked));
        $iconColor = 'text-green-500'; // Default to green
        // Set icon color based on conditions
        if ($fullDayBooked) {
            $iconColor = 'text-red-500'; // Full day booked
        } elseif ($morningBooked && $afternoonBooked) {
            $iconColor = 'text-red-500'; // Both morning and afternoon booked
        } elseif ($morningBooked || $afternoonBooked) {
            $iconColor = 'text-green-500'; // Only one of the slots booked
        }

    // Get paginated bookings for display
        $pinjam_ruangans = PinjamRuangan::where('nama_ruangan', 'Ruang R.A.Kartini')
            ->where('tanggal', $tanggal)
            ->orderBy('jam')
            ->paginate(10)
            ->appends(['tanggal' => $tanggal]);


        return view('pinjam_ruangan.ruangan_B', compact('pinjam_ruangans', 'iconColor','morningBooked', 'afternoonBooked', 'fullDayBooked', 'isFullyBooked'));
    }

    /**
     * Display the available rooms for booking.
     */
    // This method retrieves the available rooms for booking and returns a view to display them.
    // It checks the availability of the room "Ruang Dewi Sartika" for the specified date and time slots.
    public function roomsC(Request $request)
    {
        // Check if a date is provided in the request; otherwise, use today's date
        $tanggal = $request->input('tanggal') ? Carbon::parse($request->input('tanggal'))->toDateString() : Carbon::now('Asia/Jakarta')->toDateString();

    // Define the time slots
        $timeSlots = [
            'morning' => '07:00-12:00',
            'afternoon' => '13:00-16:00',
            'full_day' => 'Satu Hari'
        ];
        // Get all bookings for the room and date
        $bookings = PinjamRuangan::where('nama_ruangan', 'Ruang Dewi Sartika')
            ->where('tanggal', $tanggal)
            ->get();
        // Check availability status for each schedule type
        $morningBooked = $bookings->where('jam', $timeSlots['morning'])->isNotEmpty();
        $afternoonBooked = $bookings->where('jam', $timeSlots['afternoon'])->isNotEmpty();
        $fullDayBooked = $bookings->where('jam', $timeSlots['full_day'])->isNotEmpty();
        // Determine the status for the icon
        $isFullyBooked = ($fullDayBooked || ($morningBooked && $afternoonBooked));
        $iconColor = 'text-green-500'; // Default to green
        // Set icon color based on conditions
        if ($fullDayBooked) {
            $iconColor = 'text-red-500'; // Full day booked
        } elseif ($morningBooked && $afternoonBooked) {
            $iconColor = 'text-red-500'; // Both morning and afternoon booked
        } elseif ($morningBooked || $afternoonBooked) {
            $iconColor = 'text-green-500'; // Only one of the slots booked
        }

    // Get paginated bookings for display
        $pinjam_ruangans = PinjamRuangan::where('nama_ruangan', 'Ruang Dewi Sartika')
            ->where('tanggal', $tanggal)
            ->orderBy('jam')
            ->paginate(10)
            ->appends(['tanggal' => $tanggal]);


        return view('pinjam_ruangan.ruangan_C', compact('pinjam_ruangans', 'iconColor','morningBooked', 'afternoonBooked', 'fullDayBooked', 'isFullyBooked'));
    }

    /**
     * Display the available rooms for booking.
     */
    // This method retrieves the available rooms for booking and returns a view to display them.
    // It checks the availability of the room "Ruang dr.Wahidin Sudirohusodo" for the specified date and time slots.
    public function roomsD(Request $request)
    {
        // Check if a date is provided in the request; otherwise, use today's date
        $tanggal = $request->input('tanggal') ? Carbon::parse($request->input('tanggal'))->toDateString() : Carbon::now('Asia/Jakarta')->toDateString();

    // Define the time slots
        $timeSlots = [
            'morning' => '07:00-12:00',
            'afternoon' => '13:00-16:00',
            'full_day' => 'Satu Hari'
        ];
        // Get all bookings for the room and date
        $bookings = PinjamRuangan::where('nama_ruangan', 'Ruang dr.Wahidin Sudirohusodo')
            ->where('tanggal', $tanggal)
            ->get();
        // Check availability status for each schedule type
        $morningBooked = $bookings->where('jam', $timeSlots['morning'])->isNotEmpty();
        $afternoonBooked = $bookings->where('jam', $timeSlots['afternoon'])->isNotEmpty();
        $fullDayBooked = $bookings->where('jam', $timeSlots['full_day'])->isNotEmpty();
        // Determine the status for the icon
        $isFullyBooked = ($fullDayBooked || ($morningBooked && $afternoonBooked));
        $iconColor = 'text-green-500'; // Default to green
        // Set icon color based on conditions
        if ($fullDayBooked) {
            $iconColor = 'text-red-500'; // Full day booked
        } elseif ($morningBooked && $afternoonBooked) {
            $iconColor = 'text-red-500'; // Both morning and afternoon booked
        } elseif ($morningBooked || $afternoonBooked) {
            $iconColor = 'text-green-500'; // Only one of the slots booked
        }

    // Get paginated bookings for display
        $pinjam_ruangans = PinjamRuangan::where('nama_ruangan', 'Ruang dr.Wahidin Sudirohusodo')
            ->where('tanggal', $tanggal)
            ->orderBy('jam')
            ->paginate(10)
            ->appends(['tanggal' => $tanggal]);


        return view('pinjam_ruangan.ruangan_D', compact('pinjam_ruangans', 'iconColor','morningBooked', 'afternoonBooked', 'fullDayBooked', 'isFullyBooked'));
    }
}
