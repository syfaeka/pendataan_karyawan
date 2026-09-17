# Diagram Detail SIM PEP

Dokumen ini berisi sequence diagram dan activity diagram yang dipisah per bagian fitur agar alur sistem SIM PEP terlihat lebih jelas dan lengkap.

## Daftar Modul

1. Autentikasi dan otorisasi role.
2. Dashboard admin.
3. Dashboard employee.
4. Manajemen data karyawan.
5. Manajemen data proyek.
6. Manajemen alokasi pekerja dan workload.
7. Profil employee.
8. Progress pekerjaan dan kendala.
9. Seeder dan data awal.
10. Relasi data utama.

---

## 1. Autentikasi dan Otorisasi Role

### Sequence Diagram - Login, Session, dan Filter Role

```mermaid
sequenceDiagram
    autonumber
    actor User
    participant Browser
    participant Routes as Routes.php
    participant Auth as Auth Controller
    participant UserModel
    participant Session
    participant AuthFilter
    participant Dashboard as Dashboard Controller
    participant View

    User->>Browser: Membuka aplikasi
    Browser->>Routes: GET /
    Routes->>Auth: login()
    activate Auth
    Auth->>Session: Cek logged_in
    activate Session
    Session-->>Auth: Status session
    deactivate Session

    alt Session masih aktif
        Auth-->>Browser: Redirect ke /dashboard
    else Session belum aktif
        Auth->>View: Render auth/login.php
        activate View
        View-->>Browser: Tampilkan form login
        deactivate View
    end
    deactivate Auth

    User->>Browser: Submit username dan password
    Browser->>Routes: POST /auth/processLogin
    Routes->>Auth: processLogin()
    activate Auth
    Auth->>Auth: Validasi field username dan password

    alt Field kosong
        Auth-->>Browser: Redirect back dengan validation errors
    else Field lengkap
        Auth->>UserModel: where(username).first()
        activate UserModel
        UserModel-->>Auth: Data user atau null
        deactivate UserModel

        alt User tidak ditemukan
            Auth-->>Browser: Redirect back dengan error login
        else User ditemukan
            Auth->>Auth: password_verify(input, hash)

            alt Password salah
                Auth-->>Browser: Redirect back dengan error login
            else Password benar
                Auth->>Session: Set id_user, username, role, logged_in
                activate Session
                Session-->>Auth: Session tersimpan
                deactivate Session
                Auth-->>Browser: Redirect /dashboard
            end
        end
    end
    deactivate Auth

    Browser->>Routes: GET /dashboard
    Routes->>AuthFilter: Jalankan filter auth
    activate AuthFilter
    AuthFilter->>Session: Cek logged_in
    activate Session
    Session-->>AuthFilter: Status login
    deactivate Session

    alt Belum login
        AuthFilter-->>Browser: Redirect /auth/login
    else Sudah login
        AuthFilter->>Dashboard: index()
        activate Dashboard
        Dashboard->>Session: Ambil role
        activate Session
        Session-->>Dashboard: Role user
        deactivate Session

        alt Role admin
            Dashboard->>View: Render dashboard/admin.php
            activate View
            View-->>Dashboard: HTML dashboard admin
            deactivate View
        else Role employee
            Dashboard->>View: Render dashboard/karyawan.php
            activate View
            View-->>Dashboard: HTML dashboard employee
            deactivate View
        end
        Dashboard-->>AuthFilter: Response dashboard
        deactivate Dashboard
    end
    deactivate AuthFilter
```

### Activity Diagram - Login dan Hak Akses

```mermaid
flowchart TD
    A([Mulai]) --> B[Buka aplikasi]
    B --> C{Session logged_in?}
    C -- Ya --> D[Redirect ke dashboard]
    C -- Tidak --> E[Tampilkan form login]
    E --> F[Input username dan password]
    F --> G{Input lengkap?}
    G -- Tidak --> H[Tampilkan error validasi]
    H --> E
    G -- Ya --> I[Cari user berdasarkan username]
    I --> J{User ditemukan?}
    J -- Tidak --> K[Tampilkan error username/password salah]
    K --> E
    J -- Ya --> L[Verifikasi password hash]
    L --> M{Password benar?}
    M -- Tidak --> K
    M -- Ya --> N[Simpan data session]
    N --> O{Role user}
    O -- Admin --> P[Dashboard admin]
    O -- Employee --> Q[Dashboard employee]
    P --> R([Selesai])
    Q --> R
```

---

## 2. Dashboard Admin

### Sequence Diagram - Load Data Dashboard Admin

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Browser
    participant AuthFilter
    participant Dashboard
    participant Workload as WorkloadCalculator
    participant EmployeeModel
    participant ProjectModel
    participant AssignmentModel
    participant ProgressModel
    participant View

    Admin->>Browser: Buka /dashboard
    Browser->>AuthFilter: Request halaman dashboard
    activate AuthFilter
    AuthFilter->>AuthFilter: Cek logged_in
    AuthFilter->>Dashboard: index()
    activate Dashboard
    Dashboard->>Workload: recalculateAllActiveEmployees()
    activate Workload
    Workload->>AssignmentModel: Ambil employee_id unik dari assignment
    activate AssignmentModel
    AssignmentModel-->>Workload: Daftar employee_id
    deactivate AssignmentModel

    loop Setiap employee yang punya assignment
        Workload->>AssignmentModel: Ambil semua assignment employee
        activate AssignmentModel
        AssignmentModel-->>Workload: Daftar assignment
        deactivate AssignmentModel
        Workload->>Workload: Hitung workload dari deadline
        Workload->>AssignmentModel: Update workload jika berubah
        activate AssignmentModel
        AssignmentModel-->>Workload: Workload tersimpan
        deactivate AssignmentModel
    end
    Workload-->>Dashboard: Recalculate selesai
    deactivate Workload

    Dashboard->>EmployeeModel: countAll()
    activate EmployeeModel
    EmployeeModel-->>Dashboard: Total employees
    deactivate EmployeeModel
    Dashboard->>ProjectModel: countAll()
    activate ProjectModel
    ProjectModel-->>Dashboard: Total projects
    deactivate ProjectModel
    Dashboard->>ProjectModel: Count project progress < 100
    activate ProjectModel
    ProjectModel-->>Dashboard: Active projects
    deactivate ProjectModel
    Dashboard->>AssignmentModel: Count assignment aktif
    activate AssignmentModel
    AssignmentModel-->>Dashboard: Total assignment aktif
    deactivate AssignmentModel
    Dashboard->>ProjectModel: Ambil distinct client
    activate ProjectModel
    ProjectModel-->>Dashboard: Daftar client unik
    deactivate ProjectModel
    Dashboard->>AssignmentModel: Ambil employee_id aktif distinct
    activate AssignmentModel
    AssignmentModel-->>Dashboard: Daftar employee teralokasi
    deactivate AssignmentModel
    Dashboard->>EmployeeModel: Recent employees
    activate EmployeeModel
    EmployeeModel-->>Dashboard: 5 employee terbaru
    deactivate EmployeeModel
    Dashboard->>ProjectModel: Recent projects
    activate ProjectModel
    ProjectModel-->>Dashboard: 5 project terbaru
    deactivate ProjectModel
    Dashboard->>AssignmentModel: Join assignment, employee, project
    activate AssignmentModel
    AssignmentModel-->>Dashboard: 5 assignment aktif terbaru
    deactivate AssignmentModel
    Dashboard->>ProgressModel: getActiveKendala()
    activate ProgressModel
    ProgressModel-->>Dashboard: Kendala aktif terbaru
    deactivate ProgressModel
    Dashboard->>View: Render dashboard/admin.php
    activate View
    View-->>Browser: Tampilkan dashboard admin
    deactivate View
    deactivate Dashboard
    deactivate AuthFilter
```

### Activity Diagram - Dashboard Admin

```mermaid
flowchart TD
    A([Admin masuk dashboard]) --> B[Recalculate workload semua employee aktif]
    B --> C[Hitung total karyawan]
    C --> D[Hitung total proyek]
    D --> E[Hitung proyek aktif]
    E --> F[Hitung assignment aktif]
    F --> G[Hitung klien unik]
    G --> H[Hitung utilization employee teralokasi]
    H --> I[Ambil recent employees]
    I --> J[Ambil recent projects]
    J --> K[Ambil assignment aktif terbaru]
    K --> L[Ambil kendala aktif]
    L --> M[Tampilkan dashboard admin]
    M --> N{Ada kendala?}
    N -- Ya --> O[Tampilkan banner kendala]
    N -- Tidak --> P[Tampilkan ringkasan normal]
    O --> Q([Selesai])
    P --> Q
```

---

## 3. Dashboard Employee

### Sequence Diagram - Load Data Dashboard Employee

```mermaid
sequenceDiagram
    autonumber
    actor Employee
    participant Browser
    participant AuthFilter
    participant Dashboard
    participant Session
    participant EmployeeModel
    participant AssignmentModel
    participant ProgressModel
    participant Workload as WorkloadCalculator
    participant View

    Employee->>Browser: Buka /dashboard
    Browser->>AuthFilter: Request dashboard
    activate AuthFilter
    AuthFilter->>AuthFilter: Cek logged_in dan role employee
    AuthFilter->>Dashboard: index()
    activate Dashboard
    Dashboard->>Workload: recalculateAllActiveEmployees()
    activate Workload
    Workload-->>Dashboard: Workload aktif diperbarui
    deactivate Workload
    Dashboard->>Session: Ambil id_user
    activate Session
    Session-->>Dashboard: id_user
    deactivate Session
    Dashboard->>EmployeeModel: where(user_id).first()
    activate EmployeeModel
    EmployeeModel-->>Dashboard: Data employee
    deactivate EmployeeModel

    alt Employee tidak ditemukan
        Dashboard->>View: Render dashboard dengan data kosong
        activate View
        View-->>Browser: Tampilkan informasi terbatas
        deactivate View
    else Employee ditemukan
        Dashboard->>AssignmentModel: Ambil assignment aktif milik employee join project
        activate AssignmentModel
        AssignmentModel-->>Dashboard: Daftar assignment aktif
        deactivate AssignmentModel
        Dashboard->>Workload: getEmployeeSummaries()
        activate Workload
        Workload-->>Dashboard: Ringkasan workload per employee
        deactivate Workload
        Dashboard->>AssignmentModel: Cari deadline terdekat
        activate AssignmentModel
        AssignmentModel-->>Dashboard: Assignment deadline terdekat
        deactivate AssignmentModel
        Dashboard->>ProgressModel: getLatestByAssignments(assignmentIds)
        activate ProgressModel
        ProgressModel-->>Dashboard: Progress terakhir tiap assignment
        deactivate ProgressModel
        Dashboard->>Dashboard: Pilih lastProgress paling baru
        Dashboard->>Dashboard: Filter activeKendala
        Dashboard->>View: Render dashboard/karyawan.php
        activate View
        View-->>Browser: Tampilkan dashboard employee
        deactivate View
    end
    deactivate Dashboard
    deactivate AuthFilter
```

### Activity Diagram - Dashboard Employee

```mermaid
flowchart TD
    A([Employee masuk dashboard]) --> B[Ambil id_user dari session]
    B --> C[Cari employee berdasarkan user_id]
    C --> D{Employee ditemukan?}
    D -- Tidak --> E[Tampilkan dashboard tanpa data employee]
    E --> Z([Selesai])
    D -- Ya --> F[Ambil assignment aktif employee]
    F --> G[Ambil ringkasan workload employee]
    G --> H[Cari deadline aktif terdekat]
    H --> I[Ambil progress terakhir semua assignment]
    I --> J[Cari progress paling baru]
    J --> K[Cari progress dengan status kendala]
    K --> L[Tampilkan kartu beban kerja]
    L --> M[Tampilkan project aktif]
    M --> N{Ada kendala aktif?}
    N -- Ya --> O[Tampilkan alert kendala]
    N -- Tidak --> P[Tidak tampilkan alert]
    O --> Z
    P --> Z
```

---

## 4. Manajemen Data Karyawan

### Sequence Diagram - Tambah Karyawan

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Browser
    participant AuthFilter
    participant Employees
    participant UserModel
    participant EmployeeModel
    participant View

    Admin->>Browser: Buka /employees/create
    Browser->>AuthFilter: GET create karyawan
    activate AuthFilter
    AuthFilter->>AuthFilter: Cek role admin
    AuthFilter->>Employees: create()
    activate Employees
    Employees->>View: Render employees/create.php
    activate View
    View-->>Browser: Tampilkan form karyawan
    deactivate View
    deactivate Employees
    deactivate AuthFilter

    Admin->>Browser: Submit form karyawan
    Browser->>AuthFilter: POST /employees/store
    activate AuthFilter
    AuthFilter->>Employees: store()
    activate Employees
    Employees->>Employees: Validasi nama, email unik, nik, profesi

    alt Validasi gagal
        Employees-->>Browser: Redirect back dengan errors dan old input
    else Validasi berhasil
        Employees->>Employees: Generate username dari nama + random
        Employees->>Employees: Hash password default karyawan123
        Employees->>UserModel: Insert user role employee
        activate UserModel
        UserModel-->>Employees: id_user baru
        deactivate UserModel
        Employees->>EmployeeModel: Insert data employee dengan user_id
        activate EmployeeModel
        EmployeeModel-->>Employees: Employee tersimpan
        deactivate EmployeeModel
        Employees-->>Browser: Redirect /employees dengan success
    end
    deactivate Employees
    deactivate AuthFilter
```

### Sequence Diagram - Edit dan Hapus Karyawan

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Browser
    participant AuthFilter
    participant Employees
    participant EmployeeModel
    participant Database
    participant View

    Admin->>Browser: Buka /employees/edit/{id}
    Browser->>AuthFilter: GET edit karyawan
    activate AuthFilter
    AuthFilter->>Employees: edit(id)
    activate Employees
    Employees->>EmployeeModel: find(id)
    activate EmployeeModel

    alt Data tidak ditemukan
        EmployeeModel-->>Employees: null
        deactivate EmployeeModel
        Employees-->>Browser: Throw PageNotFound
    else Data ditemukan
        EmployeeModel-->>Employees: Data employee
        deactivate EmployeeModel
        Employees->>View: Render employees/edit.php
        activate View
        View-->>Browser: Tampilkan form edit
        deactivate View
    end
    deactivate Employees
    deactivate AuthFilter

    Admin->>Browser: Submit perubahan
    Browser->>AuthFilter: POST /employees/update/{id}
    activate AuthFilter
    AuthFilter->>Employees: update(id)
    activate Employees
    Employees->>Employees: Validasi nama, email unik kecuali id, nik, profesi

    alt Validasi gagal
        Employees-->>Browser: Redirect back dengan errors
    else Validasi berhasil
        Employees->>EmployeeModel: update(id, employeeData)
        activate EmployeeModel
        EmployeeModel-->>Employees: Data terupdate
        deactivate EmployeeModel
        Employees-->>Browser: Redirect /employees dengan success
    end
    deactivate Employees
    deactivate AuthFilter

    Admin->>Browser: Klik hapus karyawan
    Browser->>AuthFilter: POST /employees/delete/{id}
    activate AuthFilter
    AuthFilter->>Employees: delete(id)
    activate Employees
    Employees->>EmployeeModel: find(id)
    activate EmployeeModel

    alt Employee ada
        EmployeeModel-->>Employees: Data employee
        deactivate EmployeeModel
        Employees->>EmployeeModel: delete(id)
        activate EmployeeModel
        EmployeeModel->>Database: Cascade relasi user/assignment/progress
        activate Database
        Database-->>EmployeeModel: Data terkait ikut terhapus sesuai FK
        deactivate Database
        EmployeeModel-->>Employees: Delete selesai
        deactivate EmployeeModel
    else Employee tidak ada
        EmployeeModel-->>Employees: null
        deactivate EmployeeModel
        Employees->>Employees: Abaikan
    end

    Employees-->>Browser: Redirect /employees dengan success
    deactivate Employees
    deactivate AuthFilter
```

### Activity Diagram - CRUD Karyawan

```mermaid
flowchart TD
    A([Mulai]) --> B[Admin buka Data Karyawan]
    B --> C[Tampilkan daftar karyawan]
    C --> D{Pilih aksi}

    D -- Tambah --> E[Tampilkan form tambah]
    E --> F[Isi data karyawan]
    F --> G{Validasi data?}
    G -- Tidak --> H[Tampilkan error]
    H --> E
    G -- Ya --> I[Buat akun user employee]
    I --> J[Simpan data employee]
    J --> C

    D -- Edit --> K[Pilih karyawan]
    K --> L{Data ditemukan?}
    L -- Tidak --> M[Tampilkan 404]
    L -- Ya --> N[Tampilkan form edit]
    N --> O[Ubah data karyawan]
    O --> P{Validasi data?}
    P -- Tidak --> Q[Tampilkan error]
    Q --> N
    P -- Ya --> R[Update data employee]
    R --> C

    D -- Hapus --> S[Pilih karyawan]
    S --> T[Konfirmasi hapus]
    T --> U{Dikonfirmasi?}
    U -- Tidak --> C
    U -- Ya --> V[Hapus employee]
    V --> W[Relasi ikut diproses oleh foreign key cascade]
    W --> C

    D -- Selesai --> X([Selesai])
```

---

## 5. Manajemen Data Proyek

### Sequence Diagram - Tambah dan Edit Proyek

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Browser
    participant AuthFilter
    participant Projects
    participant ProjectModel
    participant View

    Admin->>Browser: Buka /projects
    Browser->>AuthFilter: GET /projects
    activate AuthFilter
    AuthFilter->>Projects: index()
    activate Projects
    Projects->>ProjectModel: orderBy(id_project DESC).findAll()
    activate ProjectModel
    ProjectModel-->>Projects: Daftar project
    deactivate ProjectModel
    Projects->>View: Render projects/index.php
    activate View
    View-->>Browser: Tampilkan tabel project
    deactivate View
    deactivate Projects
    deactivate AuthFilter

    Admin->>Browser: Buka tambah project
    Browser->>AuthFilter: GET /projects/create
    activate AuthFilter
    AuthFilter->>Projects: create()
    activate Projects
    Projects->>View: Render projects/create.php
    activate View
    View-->>Browser: Tampilkan form project
    deactivate View
    deactivate Projects
    deactivate AuthFilter

    Admin->>Browser: Submit data project
    Browser->>AuthFilter: POST /projects/store
    activate AuthFilter
    AuthFilter->>Projects: store()
    activate Projects
    Projects->>Projects: Validasi nama_project dan client

    alt Validasi gagal
        Projects-->>Browser: Redirect back dengan errors
    else Validasi berhasil
        Projects->>ProjectModel: insert(request post)
        activate ProjectModel
        ProjectModel-->>Projects: Project tersimpan
        deactivate ProjectModel
        Projects-->>Browser: Redirect /projects dengan success
    end
    deactivate Projects
    deactivate AuthFilter

    Admin->>Browser: Buka edit project
    Browser->>AuthFilter: GET /projects/edit/{id}
    activate AuthFilter
    AuthFilter->>Projects: edit(id)
    activate Projects
    Projects->>ProjectModel: find(id)
    activate ProjectModel

    alt Project tidak ditemukan
        ProjectModel-->>Projects: null
        deactivate ProjectModel
        Projects-->>Browser: Throw PageNotFound
    else Project ditemukan
        ProjectModel-->>Projects: Data project
        deactivate ProjectModel
        Projects->>View: Render projects/edit.php
        activate View
        View-->>Browser: Tampilkan form edit project
        deactivate View
    end
    deactivate Projects
    deactivate AuthFilter

    Admin->>Browser: Submit perubahan project
    Browser->>AuthFilter: POST /projects/update/{id}
    activate AuthFilter
    AuthFilter->>Projects: update(id)
    activate Projects
    Projects->>Projects: Validasi nama_project dan client

    alt Validasi gagal
        Projects-->>Browser: Redirect back dengan errors
    else Validasi berhasil
        Projects->>ProjectModel: update(id, request post)
        activate ProjectModel
        ProjectModel-->>Projects: Project terupdate
        deactivate ProjectModel
        Projects-->>Browser: Redirect /projects dengan success
    end
    deactivate Projects
    deactivate AuthFilter
```

### Activity Diagram - CRUD Proyek

```mermaid
flowchart TD
    A([Mulai]) --> B[Admin buka Data Proyek]
    B --> C[Ambil semua proyek]
    C --> D[Tampilkan tabel proyek]
    D --> E{Pilih aksi}

    E -- Tambah --> F[Tampilkan form tambah proyek]
    F --> G[Isi informasi proyek]
    G --> H{Nama proyek dan client valid?}
    H -- Tidak --> I[Tampilkan error]
    I --> F
    H -- Ya --> J[Simpan project baru]
    J --> D

    E -- Edit --> K[Pilih project]
    K --> L{Project ditemukan?}
    L -- Tidak --> M[Tampilkan 404]
    L -- Ya --> N[Tampilkan form edit]
    N --> O[Ubah data proyek]
    O --> P{Validasi berhasil?}
    P -- Tidak --> Q[Tampilkan error]
    Q --> N
    P -- Ya --> R[Update project]
    R --> D

    E -- Hapus --> S[Pilih project]
    S --> T[Konfirmasi hapus]
    T --> U{Dikonfirmasi?}
    U -- Tidak --> D
    U -- Ya --> V[Hapus project]
    V --> W[Assignment dan progress terkait ikut diproses FK cascade]
    W --> D

    E -- Selesai --> X([Selesai])
```

---

## 6. Alokasi Pekerja dan Workload

### Sequence Diagram - Tambah Banyak Assignment untuk Satu Employee

```mermaid
sequenceDiagram
    autonumber
    actor Admin
    participant Browser
    participant Assignments
    participant EmployeeModel
    participant ProjectModel
    participant AssignmentModel
    participant Workload as WorkloadCalculator
    participant View

    Admin->>Browser: Buka /assignments/create
    Browser->>Assignments: create()
    activate Assignments
    Assignments->>Workload: recalculateAllActiveEmployees()
    activate Workload
    Workload-->>Assignments: Workload aktif diperbarui
    deactivate Workload
    Assignments->>EmployeeModel: Ambil employee selain Nonaktif
    activate EmployeeModel
    EmployeeModel-->>Assignments: Daftar employee
    deactivate EmployeeModel
    Assignments->>ProjectModel: Ambil semua project
    activate ProjectModel
    ProjectModel-->>Assignments: Daftar project
    deactivate ProjectModel
    Assignments->>Workload: getEmployeeSummaries()
    activate Workload
    Workload-->>Assignments: Ringkasan workload
    deactivate Workload
    Assignments->>View: Render form alokasi
    activate View
    View-->>Browser: Tampilkan form multi project
    deactivate View
    deactivate Assignments

    Admin->>Browser: Pilih employee dan beberapa project
    Browser->>Assignments: POST /assignments/store
    activate Assignments
    Assignments->>Assignments: Validasi employee_id
    Assignments->>Assignments: validateAssignmentRows()

    loop Setiap baris assignment
        Assignments->>Assignments: Cek project_id wajib
        Assignments->>Assignments: Cek tanggal mulai wajib
        Assignments->>Assignments: Cek deadline wajib
        Assignments->>Assignments: Cek status aktif/selesai/batal
        Assignments->>Assignments: Cek deadline tidak lebih awal dari tanggal mulai
        Assignments->>AssignmentModel: Cek duplicate assignment aktif employee + project
        activate AssignmentModel
        AssignmentModel-->>Assignments: Ada atau tidak ada data duplicate
        deactivate AssignmentModel
    end

    alt Ada error validasi
        Assignments-->>Browser: Redirect back dengan semua error
    else Tidak ada error
        loop Setiap baris valid
            Assignments->>Workload: calculateAssignmentWorkload(deadline)
            activate Workload
            Workload->>Workload: Hitung daysUntilDeadline()
            Workload->>Workload: Tentukan pressure deadline
            Workload-->>Assignments: BASE_PROJECT_LOAD + pressure
            deactivate Workload
            Assignments->>AssignmentModel: Insert assignment
            activate AssignmentModel
            AssignmentModel-->>Assignments: Assignment tersimpan
            deactivate AssignmentModel
        end

        Assignments->>Workload: recalculateForEmployee(employee_id)
        activate Workload
        Workload->>AssignmentModel: Ambil semua assignment employee
        activate AssignmentModel
        AssignmentModel-->>Workload: Daftar assignment
        deactivate AssignmentModel

        loop Setiap assignment employee
            Workload->>Workload: Hitung ulang workload
            Workload->>AssignmentModel: Update workload jika berbeda
            activate AssignmentModel
            AssignmentModel-->>Workload: Workload tersimpan
            deactivate AssignmentModel
        end
        Workload-->>Assignments: Recalculate employee selesai
        deactivate Workload

        Assignments-->>Browser: Redirect /assignments dengan success
    end
    deactivate Assignments
```

### Activity Diagram - Perhitungan Workload

```mermaid
flowchart TD
    A([Mulai hitung workload]) --> B[Terima tanggal_deadline]
    B --> C{Deadline kosong?}
    C -- Ya --> D[Anggap sisa waktu 90 hari]
    C -- Tidak --> E[Hitung selisih hari dari hari ini Asia/Jakarta]
    D --> F[Tentukan deadline pressure]
    E --> F

    F --> G{Sisa hari}
    G -- Kurang dari 0 --> H[Pressure 30]
    G -- 0 sampai 7 --> I[Pressure 25]
    G -- 8 sampai 14 --> J[Pressure 20]
    G -- 15 sampai 30 --> K[Pressure 15]
    G -- 31 sampai 60 --> L[Pressure 10]
    G -- Lebih dari 60 --> M[Pressure 5]

    H --> N[Workload = 15 + pressure]
    I --> N
    J --> N
    K --> N
    L --> N
    M --> N
    N --> O[Return nilai workload]
    O --> P([Selesai])
```

### Activity Diagram - Status Total Beban Kerja

```mermaid
flowchart TD
    A([Mulai]) --> B[Ambil semua assignment aktif]
    B --> C[Kelompokkan berdasarkan employee_id]
    C --> D[Hitung active_projects per employee]
    D --> E[Jumlahkan workload aktif per employee]
    E --> F{Total workload}
    F -- Lebih dari 100 --> G[Status Overload]
    F -- 76 sampai 100 --> H[Status Berat]
    F -- 51 sampai 75 --> I[Status Padat]
    F -- 0 sampai 50 --> J[Status Aman]
    G --> K[Tampilkan class merah]
    H --> L[Tampilkan class oranye]
    I --> M[Tampilkan class amber]
    J --> N[Tampilkan class hijau]
    K --> O([Selesai])
    L --> O
    M --> O
    N --> O
```

---

## 7. Profil Employee

### Sequence Diagram - Employee Melihat dan Mengubah Profil Sendiri

```mermaid
sequenceDiagram
    autonumber
    actor Employee
    participant Browser
    participant AuthFilter
    participant Profile as EmployeeProfile Controller
    participant Session
    participant EmployeeModel
    participant View

    Employee->>Browser: Buka /profile
    Browser->>AuthFilter: GET /profile
    activate AuthFilter
    AuthFilter->>AuthFilter: Cek role employee
    AuthFilter->>Profile: index()
    activate Profile
    Profile->>Session: Ambil id_user
    activate Session
    Session-->>Profile: id_user
    deactivate Session
    Profile->>EmployeeModel: where(user_id).first()
    activate EmployeeModel
    EmployeeModel-->>Profile: Data employee atau null
    deactivate EmployeeModel

    alt Profil tidak ditemukan
        Profile-->>Browser: Redirect /dashboard dengan error
    else Profil ditemukan
        Profile->>View: Render employee_profile/index.php
        activate View
        View-->>Browser: Tampilkan read-only data dan form edit terbatas
        deactivate View
    end
    deactivate Profile
    deactivate AuthFilter

    Employee->>Browser: Submit update profil
    Browser->>AuthFilter: POST /profile/update
    activate AuthFilter
    AuthFilter->>Profile: update()
    activate Profile
    Profile->>Session: Ambil id_user
    activate Session
    Session-->>Profile: id_user
    deactivate Session
    Profile->>EmployeeModel: Cari employee milik user login
    activate EmployeeModel
    EmployeeModel-->>Profile: Data employee
    deactivate EmployeeModel
    Profile->>Profile: Validasi email dan telepon

    alt Validasi gagal
        Profile-->>Browser: Redirect back dengan errors
    else Validasi berhasil
        Profile->>Profile: Ambil hanya EDITABLE_FIELDS
        Note over Profile: Field protected seperti NIK, NPWP, BPJS, status, user_id tidak ikut diproses
        Profile->>EmployeeModel: update(id_employee, updateData)
        activate EmployeeModel
        EmployeeModel-->>Profile: Profil terupdate
        deactivate EmployeeModel
        Profile-->>Browser: Redirect /profile dengan success
    end
    deactivate Profile
    deactivate AuthFilter
```

### Activity Diagram - Edit Profil Employee

```mermaid
flowchart TD
    A([Mulai]) --> B[Employee buka Profil Saya]
    B --> C[Ambil id_user dari session]
    C --> D[Cari data employee]
    D --> E{Data ditemukan?}
    E -- Tidak --> F[Redirect dashboard dengan error]
    F --> Z([Selesai])
    E -- Ya --> G[Tampilkan data read-only]
    G --> H[Tampilkan form field editable]
    H --> I[Employee ubah kontak, alamat, bahasa, skill]
    I --> J[Submit form]
    J --> K{Email valid dan unik?}
    K -- Tidak --> L[Tampilkan error]
    L --> H
    K -- Ya --> M[Filter input berdasarkan whitelist editable]
    M --> N[Update data employee]
    N --> O[Tampilkan pesan sukses]
    O --> Z
```

---

## 8. Progress Pekerjaan dan Kendala

### Sequence Diagram - List Tugas Aktif Employee

```mermaid
sequenceDiagram
    autonumber
    actor Employee
    participant Browser
    participant Progress as EmployeeProgress Controller
    participant Session
    participant EmployeeModel
    participant AssignmentModel
    participant ProgressModel
    participant View

    Employee->>Browser: Buka /progress
    Browser->>Progress: index()
    activate Progress
    Progress->>Session: Ambil id_user
    activate Session
    Session-->>Progress: id_user
    deactivate Session
    Progress->>EmployeeModel: Cari employee berdasarkan user_id
    activate EmployeeModel
    EmployeeModel-->>Progress: Data employee atau null
    deactivate EmployeeModel

    alt Employee tidak ditemukan
        Progress-->>Browser: Redirect dashboard dengan error
    else Employee ditemukan
        Progress->>AssignmentModel: Ambil assignment aktif join project
        activate AssignmentModel
        AssignmentModel-->>Progress: Daftar assignment aktif
        deactivate AssignmentModel
        Progress->>ProgressModel: getLatestByAssignments(assignmentIds)
        activate ProgressModel
        ProgressModel-->>Progress: Map progress terakhir
        deactivate ProgressModel
        Progress->>View: Render employee_progress/index.php
        activate View
        View-->>Browser: Tampilkan kartu progress per assignment
        deactivate View
    end
    deactivate Progress
```

### Sequence Diagram - Update Progress dan Kendala

```mermaid
sequenceDiagram
    autonumber
    actor Employee
    participant Browser
    participant Progress as EmployeeProgress Controller
    participant EmployeeModel
    participant AssignmentModel
    participant ProjectModel
    participant ProgressModel
    participant View

    Employee->>Browser: Klik Update Progress
    Browser->>Progress: GET /progress/history/{assignment_id}
    activate Progress
    Progress->>EmployeeModel: Cari employee dari session
    activate EmployeeModel
    EmployeeModel-->>Progress: Data employee
    deactivate EmployeeModel
    Progress->>AssignmentModel: find(assignment_id)
    activate AssignmentModel
    AssignmentModel-->>Progress: Data assignment
    deactivate AssignmentModel
    Progress->>Progress: Cek assignment.employee_id == employee.id_employee

    alt Bukan pemilik assignment
        Progress-->>Browser: Redirect /progress dengan error akses
    else Pemilik assignment valid
        Progress->>ProjectModel: find(project_id)
        activate ProjectModel
        ProjectModel-->>Progress: Data project
        deactivate ProjectModel
        Progress->>ProgressModel: getHistoryByAssignment(assignment_id)
        activate ProgressModel
        ProgressModel-->>Progress: Riwayat progress
        deactivate ProgressModel
        Progress->>View: Render employee_progress/history.php
        activate View
        View-->>Browser: Tampilkan form update dan timeline
        deactivate View
    end
    deactivate Progress

    Employee->>Browser: Submit persentase, status, keterangan
    Browser->>Progress: POST /progress/store
    activate Progress
    Progress->>EmployeeModel: Cari employee dari session
    activate EmployeeModel
    EmployeeModel-->>Progress: Data employee
    deactivate EmployeeModel
    Progress->>AssignmentModel: find(assignment_id)
    activate AssignmentModel
    AssignmentModel-->>Progress: Data assignment
    deactivate AssignmentModel
    Progress->>Progress: Cek ownership assignment

    alt Ownership gagal
        Progress-->>Browser: Redirect /progress dengan error akses
    else Ownership valid
        Progress->>Progress: Validasi persentase 0-100
        Progress->>Progress: Validasi keterangan max 1000
        Progress->>Progress: Validasi status proses/selesai/kendala

        alt Validasi gagal
            Progress-->>Browser: Redirect back dengan errors
        else Status kendala
            Progress->>Progress: Cek komentar_kendala wajib

            alt Komentar kendala kosong
                Progress-->>Browser: Redirect back error komentar kendala
            else Komentar kendala terisi
                Progress->>ProgressModel: Insert progress dengan komentar kendala
                activate ProgressModel
                ProgressModel-->>Progress: Progress kendala tersimpan
                deactivate ProgressModel
                Progress-->>Browser: Redirect history dengan success
            end
        else Status proses atau selesai
            Progress->>ProgressModel: Insert progress tanpa komentar kendala
            activate ProgressModel
            ProgressModel-->>Progress: Progress tersimpan
            deactivate ProgressModel
            Progress-->>Browser: Redirect history dengan success
        end
    end
    deactivate Progress
```

### Activity Diagram - Pelaporan Progress

```mermaid
flowchart TD
    A([Mulai]) --> B[Employee buka Progress Pekerjaan]
    B --> C[Sistem cari data employee]
    C --> D{Employee ditemukan?}
    D -- Tidak --> E[Redirect dashboard]
    E --> Z([Selesai])
    D -- Ya --> F[Ambil assignment aktif milik employee]
    F --> G[Ambil progress terakhir setiap assignment]
    G --> H[Tampilkan kartu tugas]
    H --> I{Ada tugas aktif?}
    I -- Tidak --> J[Tampilkan empty state]
    J --> Z
    I -- Ya --> K[Employee pilih tugas]
    K --> L[Verifikasi ownership assignment]
    L --> M{Ownership valid?}
    M -- Tidak --> N[Redirect error akses]
    N --> H
    M -- Ya --> O[Tampilkan form progress dan timeline]
    O --> P[Isi persentase]
    P --> Q[Pilih status progress]
    Q --> R[Isi keterangan pekerjaan]
    R --> S{Status kendala?}
    S -- Ya --> T[Isi detail kendala]
    S -- Tidak --> U[Validasi form]
    T --> U
    U --> V{Valid?}
    V -- Tidak --> W[Tampilkan error]
    W --> O
    V -- Ya --> X[Simpan record progress baru]
    X --> Y[Tampilkan timeline terbaru]
    Y --> Z
```

### Activity Diagram - Kendala Muncul di Dashboard Admin

```mermaid
flowchart TD
    A([Mulai]) --> B[Employee submit progress]
    B --> C{Status progress kendala?}
    C -- Tidak --> D[Simpan progress normal]
    D --> Z([Selesai])
    C -- Ya --> E{Komentar kendala diisi?}
    E -- Tidak --> F[Tampilkan error wajib isi kendala]
    F --> B
    E -- Ya --> G[Simpan progress status kendala]
    G --> H[Admin membuka dashboard]
    H --> I[ProgressModel getActiveKendala]
    I --> J[Ambil progress terbaru per assignment]
    J --> K[Filter status terbaru = kendala]
    K --> L{Ada kendala aktif?}
    L -- Tidak --> M[Dashboard normal]
    L -- Ya --> N[Tampilkan banner kendala]
    N --> O[Tampilkan nama employee, project, komentar, tanggal]
    M --> Z
    O --> Z
```

---

## 9. Seeder dan Data Awal

### Sequence Diagram - DatabaseSeeder

```mermaid
sequenceDiagram
    autonumber
    actor Developer
    participant Spark as php spark db:seed
    participant Seeder as DatabaseSeeder
    participant DB as Database
    participant Workload as WorkloadCalculator
    participant AssignmentModel

    Developer->>Spark: Jalankan DatabaseSeeder
    activate Spark
    Spark->>Seeder: run()
    activate Seeder
    Seeder->>DB: SET FOREIGN_KEY_CHECKS = 0
    activate DB
    DB-->>Seeder: FK checks dimatikan
    deactivate DB
    Seeder->>DB: Truncate progress
    activate DB
    DB-->>Seeder: progress kosong
    deactivate DB
    Seeder->>DB: Truncate assignment
    activate DB
    DB-->>Seeder: assignment kosong
    deactivate DB
    Seeder->>DB: Truncate employee
    activate DB
    DB-->>Seeder: employee kosong
    deactivate DB
    Seeder->>DB: Truncate project
    activate DB
    DB-->>Seeder: project kosong
    deactivate DB
    Seeder->>DB: Truncate user
    activate DB
    DB-->>Seeder: user kosong
    deactivate DB
    Seeder->>DB: SET FOREIGN_KEY_CHECKS = 1
    activate DB
    DB-->>Seeder: FK checks diaktifkan
    deactivate DB

    Seeder->>DB: Insert 11 user
    activate DB
    DB-->>Seeder: User tersimpan
    deactivate DB
    Seeder->>DB: Insert 10 employee dengan user_id 2-11
    activate DB
    DB-->>Seeder: Employee tersimpan
    deactivate DB
    Seeder->>DB: Insert 6 project
    activate DB
    DB-->>Seeder: Project tersimpan
    deactivate DB
    Seeder->>DB: Insert 18 assignment workload awal 0
    activate DB
    DB-->>Seeder: Assignment tersimpan
    deactivate DB

    loop employee_id 1 sampai 10
        Seeder->>Workload: recalculateForEmployee(employee_id)
        activate Workload
        Workload->>AssignmentModel: Ambil assignment employee
        activate AssignmentModel
        AssignmentModel-->>Workload: Daftar assignment
        deactivate AssignmentModel
        Workload->>AssignmentModel: Update workload otomatis
        activate AssignmentModel
        AssignmentModel-->>Workload: Workload tersimpan
        deactivate AssignmentModel
        Workload-->>Seeder: Recalculate selesai
        deactivate Workload
    end

    Seeder->>DB: Insert 18 progress records
    activate DB
    DB-->>Seeder: Progress tersimpan
    deactivate DB
    Seeder-->>Spark: Echo seeder selesai
    deactivate Seeder
    deactivate Spark
```

### Activity Diagram - Seed Database

```mermaid
flowchart TD
    A([Mulai seeding]) --> B[Matikan foreign key checks]
    B --> C[Truncate tabel progress]
    C --> D[Truncate tabel assignment]
    D --> E[Truncate tabel employee]
    E --> F[Truncate tabel project]
    F --> G[Truncate tabel user]
    G --> H[Aktifkan foreign key checks]
    H --> I[Insert data user]
    I --> J[Insert data employee]
    J --> K[Insert data project]
    K --> L[Insert data assignment workload awal 0]
    L --> M[Loop employee 1 sampai 10]
    M --> N[Hitung ulang workload employee]
    N --> O{Masih ada employee?}
    O -- Ya --> M
    O -- Tidak --> P[Insert data progress]
    P --> Q[Tampilkan pesan seeder selesai]
    Q --> R([Selesai])
```

---

## 10. Relasi Data Utama

### ER Diagram Sederhana

```mermaid
erDiagram
    USER ||--o| EMPLOYEE : "user_id"
    EMPLOYEE ||--o{ ASSIGNMENT : "employee_id"
    PROJECT ||--o{ ASSIGNMENT : "project_id"
    ASSIGNMENT ||--o{ PROGRESS : "assignment_id"

    USER {
        int id_user PK
        varchar username
        varchar password
        enum role
    }

    EMPLOYEE {
        int id_employee PK
        int user_id FK
        varchar nama
        text skill
        varchar pendidikan
        varchar status_kepegawaian
        varchar profesi_keahlian
        varchar email
        varchar telepon
    }

    PROJECT {
        int id_project PK
        varchar nama_project
        varchar client
        int durasi
        decimal nilai_kontrak
        date durasi_mulai
        date durasi_akhir
        int persentase_pekerjaan
    }

    ASSIGNMENT {
        int id_assignment PK
        int employee_id FK
        int project_id FK
        int workload
        date tanggal_assign
        date tanggal_deadline
        varchar status_assignment
    }

    PROGRESS {
        int id_progress PK
        int assignment_id FK
        int persentase
        text keterangan
        date tanggal_progress
        enum status_progress
        text komentar_kendala
    }
```
