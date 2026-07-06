# Manual Testing Guide: E-Learning Portal

Follow this step-by-step guide to verify that the aligned database architecture, models, policy authorization, and premium Alpine/Tailwind frontend are fully operational.

---

## Default Seeded Accounts

The database seeder has pre-configured the following test accounts (all passwords are `password`):

*   **Admin:**
    *   Email: `admin@elearning.test`
    *   Password: `password`
*   **Guru (Teacher):**
    *   Email: `guru@elearning.test`
    *   Password: `password`
*   **Siswa (Student):**
    *   Email: `siswa@elearning.test`
    *   Password: `password` (Seeded inside class **10-A**)

---

## Step-by-Step Walkthrough

### 1. Launch the Application
1. Start your local PHP server:
   ```bash
   php artisan serve
   ```
2. Open your browser and navigate to the application URL (usually `http://127.0.0.1:8000`).
3. Click **Log in** in the top right corner.

---

### 2. Admin Flow: Manage Users & Create a New Siswa
1. Log in using the **Admin** credentials:
    *   Email: `admin@elearning.test`
    *   Password: `password`
2. You will be redirected to the **Portal Pembelajaran** dashboard.
3. Switch to the **Manajemen User** tab. You will see a list of default users with their roles and classes.
4. **Create a User:**
    *   Click **+ Tambah User Baru**. A modal will open.
    *   Enter a name (e.g. `Rudi Siswa Baru`) and email (`rudi@elearning.test`).
    *   Enter a password (e.g. `password`).
    *   Select the role **Guru** from the dropdown. Notice that the **Kelas** dropdown remains hidden.
    *   Now, change the role to **Siswa**. Notice that the **Kelas** dropdown dynamically slides down (thanks to Alpine.js).
    *   Select the class **10-A** and click **Simpan Pengguna**.
    *   The modal will close, a success notification will show up, and `Rudi Siswa Baru` will appear in the table under class `10-A`.
5. Log out by clicking your name in the top right header menu and selecting **Log Out**.

---

### 3. Teacher (Guru) Flow: Setup Course, Upload Materials, and Create Quizzes
1. Log in using the **Guru** credentials:
    *   Email: `guru@elearning.test`
    *   Password: `password`
2. **Create a Course (Mata Pelajaran):**
    *   On the **Mata Pelajaran** tab, click **+ Tambah Mata Pelajaran**.
    *   Enter a name (e.g., `Fisika Modern`) and a description (e.g., `Pengenalan teori relativitas Einstein`).
    *   Click **Simpan Kelas**. The course card will appear in the grid.
3. **Upload Course Material (Materi Ajar):**
    *   Switch to the **Materi Ajar** tab and click **+ Unggah Materi**.
    *   Select `Fisika Modern` from the dropdown list.
    *   Enter a title (e.g., `Bab 1 - Teori Relativitas Khusus`).
    *   Upload a PDF or ZIP file.
    *   Click **Unggah Materi**.
4. **Post an Assignment (Quiz Type):**
    *   Switch to the **Tugas & Latihan** tab and click **+ Buat Tugas**.
    *   Select `Fisika Modern` from the dropdown.
    *   Enter a title (e.g., `Kuis Relativitas Dasar`) and description.
    *   Select **Kuis (Teori)** as the Type. A new section **Daftar Pertanyaan Kuis** will dynamically slide down.
    *   Click **+ Tambah Soal** twice.
    *   **For Soal #1:**
        *   Question: `Siapa perumus teori relativitas khusus?`
        *   Choices (A, B, C, D): `Isaac Newton`, `Albert Einstein`, `Max Planck`, `Niels Bohr`
        *   Correct Answer select option: `B: Albert Einstein`
    *   **For Soal #2:**
        *   Question: `E = m * ...`
        *   Choices (A, B, C, D): `c`, `c^2`, `h`, `v`
        *   Correct Answer select option: `B: c^2`
    *   Select a future deadline date, and click **Posting Tugas**.
5. Log out of the Guru account.

---

### 4. Student (Siswa) Flow: Enroll, Download Materials, and Submit Quiz
1. Log in using the **Siswa** credentials:
    *   Email: `siswa@elearning.test`
    *   Password: `password`
2. **Join the Course:**
    *   On the **Mata Pelajaran** tab, locate the `Fisika Modern` card.
    *   Click **Gabung Kelas**. An `Enrolled` badge will appear on the card.
3. **Download Materials:**
    *   Switch to the **Materi Ajar** tab and click **Unduh Materi** to verify download.
4. **Submit Quiz Answers:**
    *   Switch to the **Tugas & Latihan** tab.
    *   Locate the `Kuis Relativitas Dasar` card.
    *   Click **Kerjakan Kuis**. A modal showing all questions will launch.
    *   Select answers:
        *   Question 1: Select `Albert Einstein` (Correct)
        *   Question 2: Select `c` (Wrong, correct is `c^2`)
    *   Click **Submit Kuis**.
    *   The modal closes, and the card's status updates to **Selesai / Dikumpul**.
    *   Verify the automatic grading score: **50 / 100** (since 1 out of 2 answers was correct).
5. Log out of the Siswa account.

---

### 5. Teacher (Guru) Flow: View Quiz Scores and Add Feedback
1. Log back in using the **Guru** credentials (`guru@elearning.test` / `password`).
2. Go to the **Penilaian Tugas** tab.
3. You will see the submission table containing:
    *   Student: `Andi Siswa` (Class `10-A`)
    *   Task: `Kuis Relativitas Dasar` (Kuis)
    *   Answer/Result: `Kuis (Auto-Graded)`
    *   Status/Nilai: `50 / 100`
4. In the grade form next to the submission, you can adjust the grade or enter a feedback message (e.g. `Silakan belajar lebih giat lagi!`).
5. Click **Nilai** to save feedback and grade modifications.
6. Log out.

---

### 6. Student (Siswa) Flow: Verify Feedback
1. Log back in as **Siswa** (`siswa@elearning.test` / `password`).
2. Go to the **Tugas & Latihan** tab.
3. Verify the feedback comment displays beneath your grade score on the `Kuis Relativitas Dasar` card.
