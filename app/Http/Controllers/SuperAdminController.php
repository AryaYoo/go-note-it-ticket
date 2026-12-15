<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SuperAdminController extends Controller
{
    // -------------------------------------------------------------------------
    // Dashboard
    // -------------------------------------------------------------------------

    public function dashboard()
    {
        $totalCompanies = Company::count();
        $activeCompanies = Company::where('is_active', true)->count();
        $totalUsers = User::whereNotNull('company_id')->count();
        $totalManagers = User::where('role', 'manager')->count();

        $companies = Company::withCount(['users', 'tickets'])->latest()->get();

        return view('superadmin.dashboard', compact(
            'totalCompanies',
            'activeCompanies',
            'totalUsers',
            'totalManagers',
            'companies'
        ));
    }

    // -------------------------------------------------------------------------
    // Companies
    // -------------------------------------------------------------------------

    public function companies()
    {
        $companies = Company::withCount(['users', 'tickets'])->latest()->paginate(10);
        $envKeys   = \App\Services\GeminiKeyService::getAvailableEnvKeys();
        $models    = \App\Services\GeminiKeyService::getAvailableModels();

        return view('superadmin.companies', compact('companies', 'envKeys', 'models'));
    }

    public function storeCompany(Request $request)
    {
        $request->validate([
            'name'                              => 'required|string|max:255',
            'email'                             => 'nullable|email|max:255',
            'gemini_api_key_tiket'              => 'nullable|string|max:100',
            'gemini_custom_key_tiket'           => 'nullable|string|max:500',
            'gemini_model_tiket'                => 'nullable|string|max:60',
            'gemini_custom_model_tiket'         => 'nullable|string|max:60',
            'gemini_api_key_documentation'      => 'nullable|string|max:100',
            'gemini_custom_key_documentation'   => 'nullable|string|max:500',
            'gemini_model_documentation'        => 'nullable|string|max:60',
            'gemini_custom_model_documentation' => 'nullable|string|max:60',
            'manager_name'                      => 'required|string|max:255',
            'manager_email'                     => 'required|email|max:255|unique:users,email',
            'manager_password'                  => 'required|string|min:6',
        ], [
            'manager_email.unique'    => 'Email manager sudah digunakan oleh akun lain.',
            'manager_password.min'    => 'Password manager minimal 6 karakter.',
        ]);

        // Resolusi API Key Tiket
        $keyTiket = null;
        if ($request->gemini_api_key_tiket === '__CUSTOM__' && !empty($request->gemini_custom_key_tiket)) {
            $keyTiket = 'custom_enc:' . \Illuminate\Support\Facades\Crypt::encryptString(trim($request->gemini_custom_key_tiket));
        } elseif (!empty($request->gemini_api_key_tiket) && $request->gemini_api_key_tiket !== '__CUSTOM__') {
            $keyTiket = trim($request->gemini_api_key_tiket);
        }

        // Resolusi Model Tiket
        $modelTiket = $request->gemini_model_tiket === '__CUSTOM__'
            ? trim($request->gemini_custom_model_tiket)
            : trim($request->gemini_model_tiket);

        // Resolusi API Key Dokumentasi
        $keyDoc = null;
        if ($request->gemini_api_key_documentation === '__CUSTOM__' && !empty($request->gemini_custom_key_documentation)) {
            $keyDoc = 'custom_enc:' . \Illuminate\Support\Facades\Crypt::encryptString(trim($request->gemini_custom_key_documentation));
        } elseif (!empty($request->gemini_api_key_documentation) && $request->gemini_api_key_documentation !== '__CUSTOM__') {
            $keyDoc = trim($request->gemini_api_key_documentation);
        }

        // Resolusi Model Dokumentasi
        $modelDoc = $request->gemini_model_documentation === '__CUSTOM__'
            ? trim($request->gemini_custom_model_documentation)
            : trim($request->gemini_model_documentation);

        // Buat perusahaan baru
        $company = Company::create([
            'name'                         => $request->name,
            'slug'                         => Str::slug($request->name) . '-' . Str::random(4),
            'email'                        => $request->email,
            'gemini_api_key_tiket'         => $keyTiket ?: null,
            'gemini_model_tiket'           => $modelTiket ?: null,
            'gemini_api_key_documentation' => $keyDoc ?: null,
            'gemini_model_documentation'   => $modelDoc ?: null,
            'is_active'                    => true,
        ]);

        // Buat akun manager untuk perusahaan tersebut
        User::create([
            'company_id' => $company->id,
            'name'       => $request->manager_name,
            'email'      => $request->manager_email,
            'password'   => Hash::make($request->manager_password),
            'role'       => 'manager',
            'divisi'     => null,
        ]);

        return redirect()->route('superadmin.companies')
            ->with('success', "Perusahaan \"{$company->name}\" berhasil ditambahkan beserta akun manager-nya.");
    }

    public function updateCompany(Request $request, Company $company)
    {
        $request->validate([
            'name'                              => 'required|string|max:255',
            'email'                             => 'nullable|email|max:255',
            'gemini_api_key_tiket'              => 'nullable|string|max:100',
            'gemini_custom_key_tiket'           => 'nullable|string|max:500',
            'gemini_model_tiket'                => 'nullable|string|max:60',
            'gemini_custom_model_tiket'         => 'nullable|string|max:60',
            'gemini_api_key_documentation'      => 'nullable|string|max:100',
            'gemini_custom_key_documentation'   => 'nullable|string|max:500',
            'gemini_model_documentation'        => 'nullable|string|max:60',
            'gemini_custom_model_documentation' => 'nullable|string|max:60',
            'is_active'                         => 'boolean',
        ]);

        // Resolusi API Key Tiket
        $keyTiket = $company->gemini_api_key_tiket;
        if ($request->gemini_api_key_tiket === '__CUSTOM__') {
            if (!empty($request->gemini_custom_key_tiket)) {
                $keyTiket = 'custom_enc:' . \Illuminate\Support\Facades\Crypt::encryptString(trim($request->gemini_custom_key_tiket));
            }
        } elseif (!empty($request->gemini_api_key_tiket)) {
            $keyTiket = trim($request->gemini_api_key_tiket);
        } else {
            $keyTiket = null;
        }

        // Resolusi Model Tiket
        $modelTiket = $request->gemini_model_tiket === '__CUSTOM__'
            ? trim($request->gemini_custom_model_tiket)
            : trim($request->gemini_model_tiket);

        // Resolusi API Key Dokumentasi
        $keyDoc = $company->gemini_api_key_documentation;
        if ($request->gemini_api_key_documentation === '__CUSTOM__') {
            if (!empty($request->gemini_custom_key_documentation)) {
                $keyDoc = 'custom_enc:' . \Illuminate\Support\Facades\Crypt::encryptString(trim($request->gemini_custom_key_documentation));
            }
        } elseif (!empty($request->gemini_api_key_documentation)) {
            $keyDoc = trim($request->gemini_api_key_documentation);
        } else {
            $keyDoc = null;
        }

        // Resolusi Model Dokumentasi
        $modelDoc = $request->gemini_model_documentation === '__CUSTOM__'
            ? trim($request->gemini_custom_model_documentation)
            : trim($request->gemini_model_documentation);

        $company->update([
            'name'                         => $request->name,
            'email'                        => $request->email,
            'gemini_api_key_tiket'         => $keyTiket,
            'gemini_model_tiket'           => $modelTiket ?: null,
            'gemini_api_key_documentation' => $keyDoc,
            'gemini_model_documentation'   => $modelDoc ?: null,
            'is_active'                    => $request->boolean('is_active'),
        ]);

        return redirect()->route('superadmin.companies')
            ->with('success', "Perusahaan \"{$company->name}\" berhasil diperbarui.");
    }

    /**
     * Cek validitas API Key dan Model Gemini secara realtime via AJAX.
     */
    public function testGeminiConnection(Request $request)
    {
        $request->validate([
            'api_key' => 'required|string',
            'model'   => 'nullable|string',
        ]);

        $result = \App\Services\GeminiKeyService::testConnection(
            $request->api_key,
            $request->model ?: 'gemini-2.0-flash'
        );

        return response()->json($result);
    }

    public function destroyCompany(Company $company)
    {
        // Cegah hapus perusahaan default
        if ($company->id === 1) {
            return redirect()->route('superadmin.companies')
                ->with('error', 'Perusahaan utama tidak dapat dihapus.');
        }

        $company->delete();

        return redirect()->route('superadmin.companies')
            ->with('success', 'Perusahaan berhasil dihapus.');
    }

    // -------------------------------------------------------------------------
    // Managers (users per company)
    // -------------------------------------------------------------------------

    public function managers()
    {
        $managers = User::where('role', 'manager')
            ->with(['company', 'staff'])
            ->orderBy('name')
            ->paginate(10);

        $companies = Company::where('is_active', true)->orderBy('name')->get();

        // Semua staff per company untuk modal assign
        $allStaff = User::where('role', 'staff')
            ->orderBy('name')
            ->get()
            ->groupBy('company_id');

        return view('superadmin.managers', compact('managers', 'companies', 'allStaff'));
    }

    public function storeManager(Request $request)
    {
        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'name'       => 'required|string|max:255',
            'divisi'     => 'nullable|string|max:255',
            'email'      => 'required|email|max:255|unique:users,email',
            'password'   => 'required|string|min:6',
        ], [
            'email.unique'    => 'Email sudah digunakan oleh akun lain.',
            'password.min'    => 'Password minimal 6 karakter.',
        ]);

        User::create([
            'company_id' => $request->company_id,
            'name'       => $request->name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => 'manager',
            'divisi'     => $request->filled('divisi') ? trim($request->divisi) : null,
        ]);

        return redirect()->route('superadmin.managers')
            ->with('success', 'Manager baru berhasil ditambahkan.');
    }

    public function destroyManager(User $user)
    {
        if ($user->role !== 'manager') {
            return redirect()->route('superadmin.managers')
                ->with('error', 'User yang dipilih bukan seorang manager.');
        }

        $user->delete();

        return redirect()->route('superadmin.managers')
            ->with('success', 'Manager berhasil dihapus.');
    }

    public function assignStaff(Request $request, User $user)
    {
        if ($user->role !== 'manager') {
            return redirect()->route('superadmin.managers')->with('error', 'User bukan manager.');
        }

        $staffIds = $request->input('staff_ids', []);

        // Lepas semua staff lama dari manager ini
        User::where('manager_id', $user->id)->update(['manager_id' => null]);

        // Assign staff baru
        if (!empty($staffIds)) {
            User::whereIn('id', $staffIds)
                ->where('role', 'staff')
                ->where('company_id', $user->company_id)
                ->update(['manager_id' => $user->id]);
        }

        return redirect()->route('superadmin.managers')
            ->with('success', "Anggota tim {$user->name} berhasil diperbarui.");
    }

    // -------------------------------------------------------------------------
    // Export Database SQL
    // -------------------------------------------------------------------------

    public function exportDatabase(Request $request)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Akses ditolak. Fitur ini hanya untuk Super Admin.');
        }

        $type = $request->query('type', 'full');
        if (!in_array($type, ['full', 'structure', 'data'], true)) {
            abort(400, 'Tipe export database tidak valid.');
        }

        // Tingkatkan limit eksekusi & memori untuk database dump
        @ini_set('memory_limit', '512M');
        @set_time_limit(300);

        $dbConfig = config('database.connections.mysql');
        $host     = $dbConfig['host'] ?? '127.0.0.1';
        $port     = $dbConfig['port'] ?? '3306';
        $database = $dbConfig['database'];
        $username = $dbConfig['username'];
        $password = $dbConfig['password'] ?? '';

        $filename = 'backup_' . $database . '_' . $type . '_' . date('Y-m-d_His') . '.sql';

        // 1. Coba gunakan mysqldump jika tersedia (performa cepat & standar MySQL)
        $mysqldumpPaths = [
            'mysqldump',
            'C:\\xampp\\mysql\\bin\\mysqldump.exe',
            '/usr/bin/mysqldump',
            '/usr/local/bin/mysqldump',
        ];

        $dumpBinary = null;
        foreach ($mysqldumpPaths as $path) {
            if ($path === 'mysqldump') {
                $test = @exec("mysqldump --version 2>&1", $out, $code);
                if ($code === 0) {
                    $dumpBinary = 'mysqldump';
                    break;
                }
            } elseif (@file_exists($path)) {
                $dumpBinary = $path;
                break;
            }
        }

        $tempFile = tempnam(sys_get_temp_dir(), 'db_dump_');

        if ($dumpBinary) {
            $cmd = escapeshellarg($dumpBinary)
                . " --host=" . escapeshellarg($host)
                . " --port=" . escapeshellarg($port)
                . " --user=" . escapeshellarg($username);

            if ($password !== '' && $password !== null) {
                $cmd .= " --password=" . escapeshellarg($password);
            }

            $dumpFlags = match ($type) {
                'structure' => " --no-data --default-character-set=utf8mb4 --routines --triggers ",
                'data'      => " --no-create-info --default-character-set=utf8mb4 --skip-triggers ",
                default     => " --default-character-set=utf8mb4 --routines --triggers ",
            };

            $cmd .= $dumpFlags . escapeshellarg($database) . " > " . escapeshellarg($tempFile);

            @exec($cmd, $output, $returnCode);

            if ($returnCode === 0 && file_exists($tempFile) && filesize($tempFile) > 100) {
                return response()->download($tempFile, $filename, [
                    'Content-Type' => 'application/sql',
                ])->deleteFileAfterSend(true);
            }
        }

        if (file_exists($tempFile)) {
            @unlink($tempFile);
        }

        // 2. Fallback: Ekspor SQL Native via PHP PDO
        return response()->streamDownload(function () use ($database, $type) {
            $pdo = DB::connection()->getPdo();
            $tablesResult = DB::select('SHOW TABLES');
            $tableKey = "Tables_in_" . $database;

            $typeLabel = match ($type) {
                'structure' => 'Structure Only (DDL)',
                'data'      => 'Data Only (DML)',
                default     => 'Full Database (Structure + Data)',
            };

            echo "-- ========================================================\n";
            echo "-- Go-Note Database SQL Dump\n";
            echo "-- Database: {$database}\n";
            echo "-- Export Type: {$typeLabel}\n";
            echo "-- Generated at: " . date('Y-m-d H:i:s') . "\n";
            echo "-- ========================================================\n\n";
            echo "SET FOREIGN_KEY_CHECKS=0;\n";
            echo "SET SQL_MODE=\"NO_AUTO_VALUE_ON_ZERO\";\n";
            echo "SET time_zone = \"+00:00\";\n\n";

            foreach ($tablesResult as $row) {
                $tableName = $row->$tableKey;

                // Structure
                if ($type !== 'data') {
                    $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`");
                    $createSql = $createTable[0]->{'Create Table'} ?? '';

                    echo "-- --------------------------------------------------------\n";
                    echo "-- Table structure for `{$tableName}`\n";
                    echo "-- --------------------------------------------------------\n";
                    echo "DROP TABLE IF EXISTS `{$tableName}`;\n";
                    echo $createSql . ";\n\n";
                }

                // Data
                if ($type !== 'structure') {
                    $count = DB::table($tableName)->count();
                    if ($count > 0) {
                        echo "-- Dumping data for table `{$tableName}` ({$count} rows)\n";
                        DB::table($tableName)->orderBy(DB::raw('1'))->chunk(200, function ($rows) use ($tableName, $pdo) {
                            if ($rows->isEmpty()) return;

                            $firstRow = (array) $rows->first();
                            $columns = array_keys($firstRow);
                            $colList = implode('`, `', $columns);

                            echo "INSERT INTO `{$tableName}` (`{$colList}`) VALUES\n";
                            $valuesArr = [];
                            foreach ($rows as $r) {
                                $rowArr = (array) $r;
                                $valParts = [];
                                foreach ($rowArr as $val) {
                                    if (is_null($val)) {
                                        $valParts[] = 'NULL';
                                    } elseif (is_numeric($val) && !is_string($val)) {
                                        $valParts[] = $val;
                                    } else {
                                        $valParts[] = $pdo->quote($val);
                                    }
                                }
                                $valuesArr[] = "(" . implode(', ', $valParts) . ")";
                            }
                            echo implode(",\n", $valuesArr) . ";\n\n";
                        });
                    }
                }
            }

            echo "SET FOREIGN_KEY_CHECKS=1;\n";
            echo "-- Dump completed on " . date('Y-m-d H:i:s') . "\n";
        }, $filename, [
            'Content-Type' => 'application/sql',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    // -------------------------------------------------------------------------
    // Migrasi Data (Impor SQL & Hapus Data)
    // -------------------------------------------------------------------------

    public function migration()
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Akses ditolak. Fitur ini hanya untuk Super Admin.');
        }

        $dbName = config('database.connections.mysql.database');
        $companies = Company::withCount(['users', 'tickets'])->orderBy('name')->get();

        $counts = [
            'companies'                  => DB::table('companies')->count(),
            'users'                      => DB::table('users')->count(),
            'stores'                     => DB::table('stores')->count(),
            'devices'                    => DB::table('devices')->count(),
            'tickets'                    => DB::table('tickets')->count(),
            'ticket_histories'           => DB::table('ticket_histories')->count(),
            'daily_checks'               => DB::table('daily_checks')->count(),
            'daily_check_items'          => DB::table('daily_check_items')->count(),
            'monthly_analyses'           => DB::table('monthly_analyses')->count(),
            'documentation_conversations'=> DB::table('documentation_conversations')->count(),
            'documentation_chats'        => DB::table('documentation_chats')->count(),
            'settings'                   => DB::table('settings')->count(),
        ];

        $maxUploadSize = ini_get('upload_max_filesize') ?: '40M';

        return view('superadmin.migration', compact('dbName', 'companies', 'counts', 'maxUploadSize'));
    }

    public function importDatabase(Request $request)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Akses ditolak. Fitur ini hanya untuk Super Admin.');
        }

        $request->validate([
            'sql_file'    => 'required|file|max:40960',
            'import_mode' => 'required|in:direct,replace_data',
        ], [
            'sql_file.required' => 'Pilih file .sql terlebih dahulu.',
            'sql_file.file'     => 'File upload tidak valid.',
            'sql_file.max'      => 'Ukuran file SQL maksimal 40 MB.',
        ]);

        $file = $request->file('sql_file');
        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['sql', 'txt'], true)) {
            return redirect()->route('superadmin.migration')
                ->with('error', 'Format file harus .sql.');
        }

        @ini_set('memory_limit', '512M');
        @set_time_limit(300);

        $savedAdmin = $this->snapshotSuperAdmin(auth()->user());
        $filePath = $file->getRealPath();
        $importMode = $request->input('import_mode', 'direct');

        try {
            if ($importMode === 'replace_data') {
                $this->clearTablesBeforeSqlImport($filePath);
            }

            $dbConfig = config('database.connections.mysql');
            $mysqlBinary = $this->findMysqlClientBinary();

            if ($mysqlBinary) {
                [$ok, $errorMsg] = $this->executeSqlFileWithCli($mysqlBinary, $dbConfig, $filePath);
                if (!$ok) {
                    throw new \RuntimeException($errorMsg ?: 'Gagal menjalankan perintah mysql import.');
                }
            } else {
                $this->executeSqlWithPdo($filePath);
            }

            $this->ensureSuperAdminPreserved($savedAdmin, $request);

            return redirect()->route('superadmin.migration')
                ->with('success', 'Impor database SQL (' . $file->getClientOriginalName() . ') berhasil dijalankan.');
        } catch (\Throwable $e) {
            $this->ensureSuperAdminPreserved($savedAdmin, $request);

            return redirect()->route('superadmin.migration')
                ->with('error', 'Gagal mengimpor SQL: ' . Str::limit($e->getMessage(), 300));
        }
    }

    public function purgeData(Request $request)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Akses ditolak. Fitur ini hanya untuk Super Admin.');
        }

        $request->validate([
            'purge_scope'           => 'required|in:operational,full_reset,company',
            'company_id'            => 'required_if:purge_scope,company|nullable|integer|exists:companies,id',
            'delete_company_record' => 'nullable|boolean',
            'confirm_text'          => 'required|string',
        ], [
            'purge_scope.required'  => 'Pilih cakupan penghapusan data.',
            'company_id.required_if'=> 'Pilih perusahaan yang datanya ingin dihapus.',
            'confirm_text.required' => 'Ketik konfirmasi HAPUS DATA untuk melanjutkan.',
        ]);

        if (strtoupper(trim($request->input('confirm_text'))) !== 'HAPUS DATA') {
            return redirect()->route('superadmin.migration')
                ->with('error', 'Konfirmasi gagal. Ketik tepat "HAPUS DATA" untuk menghapus data.');
        }

        @ini_set('memory_limit', '512M');
        @set_time_limit(300);

        $scope = $request->input('purge_scope');
        $savedAdmin = $this->snapshotSuperAdmin(auth()->user());

        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            if ($scope === 'operational') {
                $this->truncateExistingTables([
                    'ticket_histories',
                    'ticket_devices',
                    'tickets',
                    'daily_check_items',
                    'daily_checks',
                    'monthly_analyses',
                    'documentation_chats',
                    'documentation_conversations',
                ]);
                $message = 'Seluruh data operasional (tiket, riwayat, pengecekan harian, analisis, & dokumentasi) berhasil dihapus. Data master tetap dipertahankan.';
            } elseif ($scope === 'full_reset') {
                $this->truncateExistingTables([
                    'ticket_histories',
                    'ticket_devices',
                    'tickets',
                    'daily_check_items',
                    'daily_checks',
                    'devices',
                    'stores',
                    'monthly_analyses',
                    'documentation_chats',
                    'documentation_conversations',
                    'settings',
                    'companies',
                    'password_reset_tokens',
                    'cache',
                    'cache_locks',
                    'jobs',
                    'job_batches',
                    'failed_jobs',
                ]);
                DB::table('users')->where('role', '!=', 'superadmin')->delete();
                $message = 'Full reset berhasil: seluruh data aplikasi dihapus (akun Super Admin tetap dipertahankan).';
            } else {
                $companyId = (int) $request->input('company_id');
                $company = Company::findOrFail($companyId);
                $deleteCompanyRecord = $request->boolean('delete_company_record');

                $ticketIds = DB::table('tickets')->where('company_id', $companyId)->pluck('id');
                if ($ticketIds->isNotEmpty()) {
                    DB::table('ticket_devices')->whereIn('ticket_id', $ticketIds)->delete();
                    DB::table('ticket_histories')->whereIn('ticket_id', $ticketIds)->delete();
                }
                DB::table('ticket_histories')->where('company_id', $companyId)->delete();
                DB::table('tickets')->where('company_id', $companyId)->delete();

                $dailyCheckIds = DB::table('daily_checks')->where('company_id', $companyId)->pluck('id');
                if ($dailyCheckIds->isNotEmpty()) {
                    DB::table('daily_check_items')->whereIn('daily_check_id', $dailyCheckIds)->delete();
                }
                DB::table('daily_checks')->where('company_id', $companyId)->delete();

                DB::table('devices')->where('company_id', $companyId)->delete();
                DB::table('stores')->where('company_id', $companyId)->delete();
                DB::table('monthly_analyses')->where('company_id', $companyId)->delete();
                DB::table('documentation_chats')->where('company_id', $companyId)->delete();
                DB::table('documentation_conversations')->where('company_id', $companyId)->delete();
                DB::table('settings')->where('company_id', $companyId)->delete();

                if ($deleteCompanyRecord) {
                    DB::table('users')->where('company_id', $companyId)->where('role', '!=', 'superadmin')->delete();
                    DB::table('companies')->where('id', $companyId)->delete();
                    $message = "Seluruh data dan profil perusahaan \"{$company->name}\" berhasil dihapus.";
                } else {
                    $message = "Seluruh data operasional & master milik perusahaan \"{$company->name}\" berhasil dihapus (akun & perusahaan tetap ada).";
                }
            }
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        $this->ensureSuperAdminPreserved($savedAdmin, $request);

        return redirect()->route('superadmin.migration')->with('success', $message);
    }

    private function snapshotSuperAdmin(User $user): array
    {
        return [
            'name'       => $user->name,
            'email'      => $user->email,
            'password'   => $user->password,
            'role'       => 'superadmin',
            'divisi'     => $user->divisi,
            'company_id' => null,
            'created_at' => $user->created_at ?? now(),
            'updated_at' => now(),
        ];
    }

    private function ensureSuperAdminPreserved(array $savedAdmin, Request $request): void
    {
        if (!Schema::hasTable('users')) {
            return;
        }

        $admin = User::where('email', $savedAdmin['email'])->where('role', 'superadmin')->first()
            ?? User::where('role', 'superadmin')->first();

        if (!$admin) {
            $id = DB::table('users')->insertGetId($savedAdmin);
            $admin = User::find($id);
        }

        if ($admin) {
            Auth::login($admin);
            if ($request->hasSession()) {
                $request->session()->regenerate();
            }
        }
    }

    private function truncateExistingTables(array $tables): void
    {
        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                DB::table($table)->truncate();
            }
        }
    }

    private function clearTablesBeforeSqlImport(string $filePath): void
    {
        $sqlContent = @file_get_contents($filePath) ?: '';
        $tablesToTruncate = [
            'ticket_histories',
            'ticket_devices',
            'tickets',
            'daily_check_items',
            'daily_checks',
            'devices',
            'stores',
            'monthly_analyses',
            'documentation_chats',
            'documentation_conversations',
            'settings',
            'users',
            'companies',
            'password_reset_tokens',
            'cache',
            'cache_locks',
            'jobs',
            'job_batches',
            'failed_jobs',
        ];

        if (preg_match('/INSERT\s+(?:IGNORE\s+)?INTO\s+`?migrations`?\b/i', $sqlContent)) {
            $tablesToTruncate[] = 'migrations';
        }
        if (preg_match('/INSERT\s+(?:IGNORE\s+)?INTO\s+`?sessions`?\b/i', $sqlContent)) {
            $tablesToTruncate[] = 'sessions';
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        try {
            $this->truncateExistingTables($tablesToTruncate);
        } finally {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    private function findMysqlClientBinary(): ?string
    {
        $paths = [
            'mysql',
            'C:\\xampp\\mysql\\bin\\mysql.exe',
            '/usr/bin/mysql',
            '/usr/local/bin/mysql',
        ];

        foreach ($paths as $path) {
            if ($path === 'mysql') {
                @exec('mysql --version 2>&1', $out, $code);
                if ($code === 0) {
                    return 'mysql';
                }
            } elseif (@file_exists($path)) {
                return $path;
            }
        }

        return null;
    }

    private function executeSqlFileWithCli(string $binary, array $dbConfig, string $filePath): array
    {
        $host     = $dbConfig['host'] ?? '127.0.0.1';
        $port     = $dbConfig['port'] ?? '3306';
        $database = $dbConfig['database'];
        $username = $dbConfig['username'];
        $password = $dbConfig['password'] ?? '';

        $cmd = escapeshellarg($binary)
            . ' --host=' . escapeshellarg($host)
            . ' --port=' . escapeshellarg($port)
            . ' --user=' . escapeshellarg($username);

        if ($password !== '' && $password !== null) {
            $cmd .= ' --password=' . escapeshellarg($password);
        }

        $cmd .= ' --default-character-set=utf8mb4 --max-allowed-packet=64M ' . escapeshellarg($database);

        $descriptors = [
            0 => ['file', $filePath, 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $process = @proc_open($cmd, $descriptors, $pipes);
        if (!is_resource($process)) {
            return [false, 'Tidak dapat menjalankan proses mysql client.'];
        }

        $stdout = stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);

        $exitCode = proc_close($process);
        if ($exitCode !== 0) {
            return [false, trim($stderr ?: $stdout ?: "Exit code: {$exitCode}")];
        }

        return [true, ''];
    }

    private function executeSqlWithPdo(string $filePath): void
    {
        $pdo = DB::connection()->getPdo();
        $handle = fopen($filePath, 'r');
        if (!$handle) {
            throw new \RuntimeException('Gagal membuka file SQL.');
        }

        $delimiter = ';';
        $buffer = '';
        $inSingle = false;
        $inDouble = false;
        $inBacktick = false;
        $inBlockComment = false;

        $pdo->exec('SET FOREIGN_KEY_CHECKS=0;');

        try {
            while (($line = fgets($handle)) !== false) {
                $trimmed = trim($line);

                if (!$inSingle && !$inDouble && !$inBacktick && !$inBlockComment) {
                    if ($trimmed === '' || str_starts_with($trimmed, '--') || str_starts_with($trimmed, '#')) {
                        continue;
                    }
                    if (preg_match('/^DELIMITER\s+(\S+)$/i', $trimmed, $m)) {
                        $delimiter = $m[1];
                        continue;
                    }
                }

                $len = strlen($line);
                for ($i = 0; $i < $len; $i++) {
                    $ch = $line[$i];
                    $next = ($i + 1 < $len) ? $line[$i + 1] : '';

                    if ($inBlockComment) {
                        $buffer .= $ch;
                        if ($ch === '*' && $next === '/') {
                            $buffer .= '/';
                            $i++;
                            $inBlockComment = false;
                        }
                        continue;
                    }

                    if (!$inSingle && !$inDouble && !$inBacktick) {
                        if ($ch === '/' && $next === '*') {
                            $inBlockComment = true;
                            $buffer .= '/*';
                            $i++;
                            continue;
                        }
                        if (($ch === '-' && $next === '-') || $ch === '#') {
                            break;
                        }
                    }

                    if ($ch === "'" && !$inDouble && !$inBacktick) {
                        if ($inSingle && $next === "'") {
                            $buffer .= "''";
                            $i++;
                            continue;
                        }
                        if (!$this->isEscapedChar($line, $i)) {
                            $inSingle = !$inSingle;
                        }
                    } elseif ($ch === '"' && !$inSingle && !$inBacktick && !$this->isEscapedChar($line, $i)) {
                        $inDouble = !$inDouble;
                    } elseif ($ch === '`' && !$inSingle && !$inDouble) {
                        $inBacktick = !$inBacktick;
                    }

                    $buffer .= $ch;

                    if (!$inSingle && !$inDouble && !$inBacktick && str_ends_with($buffer, $delimiter)) {
                        $stmt = trim(substr($buffer, 0, -strlen($delimiter)));
                        $buffer = '';
                        if ($stmt !== '') {
                            $pdo->exec($stmt);
                        }
                    }
                }
            }

            $remaining = trim($buffer);
            if ($remaining !== '') {
                $pdo->exec($remaining);
            }
        } finally {
            fclose($handle);
            $pdo->exec('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    private function isEscapedChar(string $line, int $index): bool
    {
        $backslashes = 0;
        for ($i = $index - 1; $i >= 0 && $line[$i] === '\\'; $i--) {
            $backslashes++;
        }
        return ($backslashes % 2) === 1;
    }

    // -------------------------------------------------------------------------
    // Pengaturan Sistem (Settings)
    // -------------------------------------------------------------------------

    public function settings(Request $request)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Akses ditolak. Fitur ini hanya untuk Super Admin.');
        }

        $showDemoCredentials = \App\Models\Setting::isTrue('show_demo_credentials', true, null);
        $companies = Company::orderBy('name')->get();

        $selectedCompanyId = null;
        if ($request->filled('company_id') && $request->query('company_id') !== 'global') {
            $selectedCompanyId = (int) $request->query('company_id');
        } elseif (!$request->has('company_id')) {
            $selectedCompanyId = $companies->first()?->id;
        }

        $selectedCompany = $selectedCompanyId ? $companies->firstWhere('id', $selectedCompanyId) : null;
        $geminiStats     = \App\Services\GeminiService::getUsageStats($selectedCompany);
        $docGeminiStats  = \App\Services\DocumentationChatService::getUsageStats($selectedCompany);

        return view('superadmin.settings', compact(
            'showDemoCredentials',
            'companies',
            'selectedCompany',
            'geminiStats',
            'docGeminiStats'
        ));
    }

    public function updateSettings(Request $request)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Akses ditolak. Fitur ini hanya untuk Super Admin.');
        }

        $showDemo = $request->boolean('show_demo_credentials') ? '1' : '0';
        \App\Models\Setting::where('key', 'show_demo_credentials')->whereNotNull('company_id')->delete();
        \App\Models\Setting::set('show_demo_credentials', $showDemo, null);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success'               => true,
                'show_demo_credentials' => $showDemo === '1',
                'message'               => $showDemo === '1'
                    ? 'Akun demo kini ditampilkan di halaman login.'
                    : 'Akun demo kini disembunyikan dari halaman login.',
            ]);
        }

        return redirect()->route('superadmin.settings')->with('success', 'Pengaturan berhasil disimpan.');
    }

    public function resetGeminiQuota(Request $request)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403, 'Akses ditolak. Fitur ini hanya untuk Super Admin.');
        }

        $today     = now()->toDateString();
        $type      = $request->input('type', 'all');
        $companyId = $request->filled('company_id') ? (int) $request->input('company_id') : null;

        if ($type === 'tiket' || $type === 'all') {
            \App\Models\Setting::set("gemini_req_{$today}", 0, $companyId);
            \App\Models\Setting::set("gemini_tok_{$today}", 0, $companyId);
            \App\Models\Setting::set('gemini_last_error', '', $companyId);
        }

        if ($type === 'documentation' || $type === 'all') {
            \App\Models\Setting::set("doc_gemini_req_{$today}", 0, $companyId);
            \App\Models\Setting::set("doc_gemini_tok_{$today}", 0, $companyId);
            \App\Models\Setting::set('doc_gemini_last_error', '', $companyId);
        }

        $label  = $type === 'documentation' ? 'Chat Dokumentasi' : ($type === 'tiket' ? 'Analisis Tiket' : 'Gemini AI');
        $params = $companyId ? ['company_id' => $companyId] : ['company_id' => 'global'];

        return redirect()->route('superadmin.settings', $params)
            ->with('success', "Statistik kuota {$label} untuk hari ini berhasil di-reset.");
    }
}
