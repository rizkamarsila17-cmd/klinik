<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class PasienController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $pasien = Pasien::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('nama', 'like', "%{$q}%")
                        ->orWhere('nik', 'like', "%{$q}%")
                        ->orWhere('no_RM', 'like', "%{$q}%");
                });
            })
            ->orderBy('no_RM')
            ->get();

        return view('petugas.pasien.index', compact('pasien', 'q'));
    }

    public function create()
    {
        return view('petugas.pasien.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nik' => ['required', 'regex:/^\d{16}$/', 'unique:pasien,nik'],
            'nama' => ['required', 'string', 'max:255'],
            'tgl_lahir' => ['required', 'date', 'before_or_equal:today'],
            'jenis_pasien' => ['required', Rule::in(['umum', 'bpjs'])],
        ], [
            'nik.regex' => 'NIK harus 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar atas nama pasien lain.',
        ]);

        DB::transaction(function () use ($data) {
            $terakhir = Pasien::lockForUpdate()->max('id_pasien') ?? 0;
            $data['no_rm'] = 'RM-' . str_pad($terakhir + 1, 6, '0', STR_PAD_LEFT);
            $data['nama'] = mb_convert_case($data['nama'], MB_CASE_TITLE, 'UTF-8');

            Pasien::create($data);
        });

        return redirect()->route('petugas.pasien.index')
            ->with('sukses', 'Pasien berhasil disimpan.');
    }

    public function importCsv(Request $request)
    {
        $request->validate([
            'file_csv' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $file = fopen($request->file('file_csv')->getRealPath(), 'r');

        $header = fgetcsv($file, 0, ',', '"', '');

        if (! $header) {
            fclose($file);

            return back()->withErrors([
                'file_csv' => 'File CSV kosong atau tidak valid.',
            ]);
        }

        $header = array_map(
            fn ($kolom) => strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', $kolom))),
            $header
        );

        $wajib = [
            'nik',
            'nama',
            'tgl_lahir',
            'jenis_kelamin',
            'telepon',
            'alamat',
            'jenis_pasien',
        ];

        if ($header !== $wajib) {
            fclose($file);

            return back()->withErrors([
                'file_csv' => 'Urutan header CSV tidak sesuai format yang ditentukan.',
            ]);
        }

        $berhasil = 0;
        $gagal = 0;
        $baris = 1;
        $kesalahan = [];
        $nikDalamFile = [];

        DB::transaction(function () use (
            $file,
            &$berhasil,
            &$gagal,
            &$baris,
            &$kesalahan,
            &$nikDalamFile
        ) {
            $terakhir = Pasien::lockForUpdate()->max('id_pasien') ?? 0;

            while (($kolom = fgetcsv($file, 0, ',', '"', '')) !== false) {
                $baris++;

                if (count($kolom) === 1 && trim($kolom[0]) === '') {
                    continue;
                }

                if (count($kolom) !== 7) {
                    $gagal++;
                    $kesalahan[] = "Baris {$baris}: jumlah kolom tidak sesuai.";
                    continue;
                }

                $data = array_combine([
                    'nik',
                    'nama',
                    'tgl_lahir',
                    'jenis_kelamin',
                    'telepon',
                    'alamat',
                    'jenis_pasien',
                ], array_map('trim', $kolom));

                $data['jenis_pasien'] = strtolower($data['jenis_pasien']);
                $data['jenis_kelamin'] = strtoupper($data['jenis_kelamin']);

                foreach (['jenis_kelamin', 'telepon', 'alamat'] as $kolomOpsional) {
                    if ($data[$kolomOpsional] === '') {
                        $data[$kolomOpsional] = null;
                    }
                }

                $tanggal = trim($data['tgl_lahir']);
                $tanggalValid = false;

                foreach (['d/m/Y', 'd-m-Y', 'Y-m-d'] as $format) {
                    $hasilTanggal = \DateTime::createFromFormat('!' . $format, $tanggal);

                    if ($hasilTanggal && $hasilTanggal->format($format) === $tanggal) {
                        $data['tgl_lahir'] = $hasilTanggal->format('Y-m-d');
                        $tanggalValid = true;
                        break;
                    }
                }

                if (! $tanggalValid) {
                    $gagal++;
                    $kesalahan[] = "Baris {$baris}: format tanggal lahir tidak valid.";
                    continue;
                }

                if (in_array($data['nik'], $nikDalamFile, true)) {
                    $gagal++;
                    $kesalahan[] = "Baris {$baris}: NIK duplikat di dalam file CSV.";
                    continue;
                }

                $validator = Validator::make($data, [
                    'nik' => ['required', 'regex:/^\d{16}$/', 'unique:pasien,nik'],
                    'nama' => ['required', 'string', 'max:255'],
                    'tgl_lahir' => ['required', 'date', 'before_or_equal:today'],
                    'jenis_kelamin' => ['nullable', Rule::in(['L', 'P'])],
                    'telepon' => ['nullable', 'string', 'max:15'],
                    'alamat' => ['nullable', 'string'],
                    'jenis_pasien' => ['required', Rule::in(['umum', 'bpjs'])],
                ]);

                if ($validator->fails()) {
                    $gagal++;
                    $kesalahan[] = "Baris {$baris}: " . implode(', ', $validator->errors()->all());
                    continue;
                }

                $data['no_rm'] = 'RM-' . str_pad(++$terakhir, 6, '0', STR_PAD_LEFT);
                $data['nama'] = mb_convert_case($data['nama'], MB_CASE_TITLE, 'UTF-8');

                Pasien::create($data);

                $nikDalamFile[] = $data['nik'];
                $berhasil++;
            }
        });

        fclose($file);

        return back()
            ->with('sukses', "{$berhasil} pasien berhasil diimpor, {$gagal} baris dilewati.")
            ->with('kesalahan_import', $kesalahan);
    }

    public function aturPassword(Request $request, Pasien $pasien)
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'min:8'],
        ], [
            'password.min' => 'Password sementara minimal 8 karakter.',
        ]);

        $pasien->update([
            'password' => $data['password'],
            'wajib_gpassword' => true,
        ]);

        return back()->with('sukses', "Password sementara untuk {$pasien->nama} sudah diatur.");
    }
}
