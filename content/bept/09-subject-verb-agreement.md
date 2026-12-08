---
format: 1
id: bept-subject-verb-agreement
course:
  slug: bept
  title: BEPT
  description: Persiapan Brawijaya English Proficiency Test (format TOEFL ITP) — Structure & Written Expression, Reading, Listening.
title: Subject-Verb Agreement
summary: Verb harus cocok dengan subject aslinya, tunggal atau jamak. Cara menemukan subject di balik phrase pengganggu, plus aturan khusus each/every, a number of, either/neither, dan noun yang "menipu".
order: 9
version: 4
status: draft
updated: '2026-12-08'
quiz:
  A: 15
  B: 10
  C: 7
objectives:
  - id: find-subject
    text: Menemukan subject asli dan mengabaikan prepositional/interrupting phrase
  - id: indefinite
    text: Indefinite pronoun dan each/every/one of selalu singular
  - id: quantity
    text: 'Ekspresi jumlah: a number of vs the number of, some/most/all of'
  - id: compound
    text: 'Subject gabungan: and, or/nor, either...or, neither...nor, not only...but also'
  - id: special-nouns
    text: Noun yang "menipu" (uncountable, bidang studi -ics, plural Latin/Yunani, uang/jarak/waktu, collective noun)
  - id: there
    text: There is / there are mengikuti noun setelahnya
sources:
  - title: Purdue OWL — Subject/Verb Agreement
    url: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - title: ETS — TOEFL ITP Test Content (Structure and Written Expression)
    url: https://www.ets.org/toefl/itp/test-content.html
  - title: ETS — TOEFL ITP Level 1 Sample Questions, Section 2
    url: https://toefl-samples.ets-rschtech-prod.c.ets.org/toefl_www/toefl_itp/test_preparation/sample_questions/level1_section2_structure_written_expression.html
questions:
  # ---------------------------------------------------------------- Tier A: pilih bentuk verb
  - id: a01
    tier: A
    type: choice
    objective: find-subject
    prompt: The list of required books ____ posted on the board.
    choices: ['are', 'is']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The list} {K: of required books} {V: is posted} {K: on the board}.

      Coret dulu *of required books* (keterangan). Subject aslinya *The list* (sebuah daftar), yang **tunggal**, jadi *is*. Kata *books* yang jamak hanya pengecoh karena letaknya paling dekat dengan verb.

      - **Arti:** Daftar buku wajib ditempel di papan.
      - **Kosakata:** *list* = daftar · *required* = wajib · *post* = menempelkan, mengumumkan · *board* = papan
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: a02
    tier: A
    type: choice
    objective: indefinite
    prompt: Everyone in the dormitories ____ to attend the meeting.
    choices: ['has', 'have']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Everyone} {K: in the dormitories} {V: has} {O: to attend the meeting}.

      *Everyone* artinya "semua orang", tapi secara grammar selalu **tunggal** (dihitung "setiap satu orang"). Jadi *has*.

      - **Arti:** Semua orang di asrama harus menghadiri rapat.
      - **Kosakata:** *dormitory* = asrama · *have to* = harus · *attend* = menghadiri · *meeting* = rapat
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: a03
    tier: A
    type: choice
    objective: compound
    prompt: Neither the students nor the teacher ____ aware of the change.
    choices: ['were', 'was']
    answer: B
    explanation: |
      **Kalimat lengkap:** {C: Neither} {S: the students} {C: nor} {S: the teacher} {V: was} {O: aware of the change}.

      Dengan *neither...nor*, verb mengikuti subject yang **paling dekat** dengan verb: *the teacher* (tunggal), jadi *was*.

      - **Arti:** Baik para siswa maupun gurunya tidak menyadari perubahan itu.
      - **Kosakata:** *neither...nor* = baik...maupun...tidak · *aware of* = menyadari · *change* = perubahan
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: a04
    tier: A
    type: choice
    objective: compound
    prompt: Either the manager or the assistants ____ the key.
    choices: ['has', 'have']
    answer: B
    explanation: |
      **Kalimat lengkap:** {C: Either} {S: the manager} {C: or} {S: the assistants} {V: have} {O: the key}.

      Subject terdekat dengan verb adalah *the assistants* (jamak), jadi *have*.

      - **Arti:** Entah manajernya atau para asistennya yang memegang kunci.
      - **Kosakata:** *either...or* = entah...atau · *assistant* = asisten · *key* = kunci
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: a05
    tier: A
    type: choice
    objective: quantity
    prompt: A number of students ____ absent today.
    choices: ['are', 'is']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: A number of students} {V: are} {O: absent} {K: today}.

      *A number of* = "sejumlah / beberapa", sehingga yang dibicarakan adalah para siswa (banyak). Jadi **jamak**: *are*.

      - **Arti:** Sejumlah siswa tidak hadir hari ini.
      - **Kosakata:** *a number of* = sejumlah, beberapa · *absent* = tidak hadir
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: a06
    tier: A
    type: choice
    objective: quantity
    prompt: The number of students in the class ____ increased.
    choices: ['has', 'have']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The number} {K: of students in the class} {V: has increased}.

      *The number of* = "**jumlah**". Yang naik adalah angkanya, yaitu satu angka, jadi **tunggal**: *has*.

      - **Arti:** Jumlah siswa di kelas itu telah bertambah.
      - **Kosakata:** *the number of* = jumlah · *increase* = bertambah, meningkat
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: a07
    tier: A
    type: choice
    objective: special-nouns
    prompt: Economics ____ the study of how people use limited resources.
    choices: ['is', 'are']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Economics} {V: is} {O: the study of how people use limited resources}.

      Nama bidang ilmu berakhiran *-ics* (economics, physics, mathematics, statistics) memang berakhiran -s, tapi dihitung **satu bidang ilmu**, jadi tunggal.

      - **Arti:** Ilmu ekonomi adalah ilmu tentang bagaimana orang menggunakan sumber daya yang terbatas.
      - **Kosakata:** *economics* = ilmu ekonomi · *study* = kajian, ilmu · *limited* = terbatas · *resources* = sumber daya
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: a08
    tier: A
    type: choice
    objective: special-nouns
    prompt: The criteria for the scholarship ____ very strict.
    choices: ['is', 'are']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The criteria} {K: for the scholarship} {V: are} {O: very strict}.

      *criteria* adalah bentuk **jamak** dari *criterion* (satu kriteria). Tidak berakhiran -s, tapi tetap jamak.

      - **Arti:** Kriteria untuk beasiswa itu sangat ketat.
      - **Kosakata:** *criteria* = kriteria (jamak) · *scholarship* = beasiswa · *strict* = ketat
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: a09
    tier: A
    type: choice
    objective: special-nouns
    prompt: Five kilometers ____ a long distance to walk to school.
    choices: ['is', 'are']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Five kilometers} {V: is} {O: a long distance} {K: to walk to school}.

      Jarak, uang, dan waktu dianggap **satu kesatuan** ("jarak 5 km itu"), jadi tunggal.

      - **Arti:** Lima kilometer adalah jarak yang jauh untuk berjalan kaki ke sekolah.
      - **Kosakata:** *distance* = jarak · *long* = jauh, panjang · *walk* = berjalan kaki
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: a10
    tier: A
    type: choice
    objective: find-subject
    prompt: The professor, together with her students, ____ the museum every year.
    choices: ['visits', 'visit']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The professor}, {K: together with her students}, {V: visits} {O: the museum} {K: every year}.

      *together with her students* = "bersama mahasiswanya" adalah **interrupting phrase** (sisipan) dan tidak dihitung. Subject-nya *The professor* (tunggal), jadi *visits*.

      - **Arti:** Profesor itu, bersama mahasiswanya, mengunjungi museum setiap tahun.
      - **Kosakata:** *together with* = bersama · *visit* = mengunjungi · *every year* = setiap tahun
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: a11
    tier: A
    type: choice
    objective: there
    prompt: There ____ several reasons for the delay.
    choices: ['is', 'are']
    answer: B
    explanation: |
      **Kalimat lengkap:** There {V: are} {S: several reasons} {K: for the delay}.

      *There* **bukan** subject. Subject aslinya ada **setelah** verb: *several reasons* (jamak), jadi *are*.

      - **Arti:** Ada beberapa alasan atas keterlambatan itu.
      - **Kosakata:** *several* = beberapa · *reason* = alasan · *delay* = keterlambatan, penundaan
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: a12
    tier: A
    type: choice
    objective: indefinite
    prompt: Each of the participants ____ a certificate.
    choices: ['receives', 'receive']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Each} {K: of the participants} {V: receives} {O: a certificate}.

      Subject-nya *Each* (masing-masing **satu**). *of the participants* hanya keterangan. Jadi tunggal: *receives*.

      - **Arti:** Setiap peserta menerima sertifikat.
      - **Kosakata:** *each of* = masing-masing dari · *participant* = peserta · *receive* = menerima · *certificate* = sertifikat
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: a13
    tier: A
    type: choice
    objective: quantity
    prompt: Some of the water ____ been contaminated.
    choices: ['have', 'has']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: Some of the water} {V: has been contaminated}.

      Untuk *some of / most of / all of / half of*, verb mengikuti noun **setelah of**. *water* tidak bisa dihitung (uncountable), sehingga dianggap tunggal: *has*.

      - **Arti:** Sebagian air itu telah tercemar.
      - **Kosakata:** *some of* = sebagian dari · *contaminate* = mencemari · *has been contaminated* = telah tercemar
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: a14
    tier: A
    type: choice
    objective: quantity
    prompt: Some of the cakes ____ been eaten.
    choices: ['has', 'have']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: Some of the cakes} {V: have been eaten}.

      Noun setelah *of* adalah *cakes* (jamak), jadi *have*. Bandingkan dengan *Some of the water **has***.

      - **Arti:** Sebagian kue itu sudah dimakan.
      - **Kosakata:** *cake* = kue · *eaten* (V3 dari *eat*) = dimakan
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html

  - id: a15
    tier: A
    type: choice
    objective: special-nouns
    prompt: The news about the election ____ surprising.
    choices: ['was', 'were']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The news} {K: about the election} {V: was} {O: surprising}.

      *news* (berita) berakhiran -s, tapi **uncountable** dan selalu tunggal.

      - **Arti:** Berita tentang pemilu itu mengejutkan.
      - **Kosakata:** *news* = berita · *election* = pemilu · *surprising* = mengejutkan
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: a16
    tier: A
    type: choice
    objective: special-nouns
    prompt: My family ____ in Surabaya.
    choices: ['lives', 'live']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: My family} {V: lives} {K: in Surabaya}.

      *family* adalah collective noun. Isinya banyak orang, tapi dalam bahasa Inggris Amerika (gaya TOEFL) dihitung **satu keluarga**, jadi tunggal.

      - **Arti:** Keluargaku tinggal di Surabaya.
      - **Kosakata:** *family* = keluarga · *live* = tinggal
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: a17
    tier: A
    type: choice
    objective: compound
    prompt: Both the bus and the train ____ late this morning.
    choices: ['was', 'were']
    answer: B
    explanation: |
      **Kalimat lengkap:** {C: Both} {S: the bus} {C: and} {S: the train} {V: were} {O: late} {K: this morning}.

      *Both A and B* = dua hal, jadi **jamak**: *were*.

      - **Arti:** Baik bus maupun keretanya terlambat pagi ini.
      - **Kosakata:** *both...and* = baik...maupun · *train* = kereta · *late* = terlambat
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: a18
    tier: A
    type: choice
    objective: quantity
    prompt: Half of the students ____ finished the assignment.
    choices: ['has', 'have']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: Half of the students} {V: have finished} {O: the assignment}.

      *Half of* → ikuti noun setelah *of*, yaitu *students* (jamak), jadi *have*.

      - **Arti:** Separuh dari para siswa sudah menyelesaikan tugasnya.
      - **Kosakata:** *half of* = separuh dari · *finish* = menyelesaikan · *assignment* = tugas
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: a19
    tier: A
    type: choice
    objective: indefinite
    prompt: Nobody in my class ____ the answer.
    choices: ['knows', 'know']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Nobody} {K: in my class} {V: knows} {O: the answer}.

      *Nobody* (tidak seorang pun) adalah indefinite pronoun, jadi selalu **tunggal**: *knows*.

      - **Arti:** Tidak seorang pun di kelasku yang tahu jawabannya.
      - **Kosakata:** *nobody* = tidak seorang pun · *know* = tahu · *answer* = jawaban
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: a20
    tier: A
    type: choice
    objective: special-nouns
    prompt: The people in this village ____ very friendly.
    choices: ['is', 'are']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The people} {K: in this village} {V: are} {O: very friendly}.

      *people* (orang-orang) sudah **jamak**, walaupun tanpa -s. Bentuk tunggalnya *person*.

      - **Arti:** Orang-orang di desa ini sangat ramah.
      - **Kosakata:** *people* = orang-orang · *village* = desa · *friendly* = ramah
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: a21
    tier: A
    type: choice
    objective: special-nouns
    prompt: Two hours ____ enough time to finish the exam.
    choices: ['is', 'are']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Two hours} {V: is} {O: enough time} {K: to finish the exam}.

      Lama **waktu** dianggap satu kesatuan ("durasi dua jam itu"), jadi tunggal.

      - **Arti:** Dua jam adalah waktu yang cukup untuk menyelesaikan ujian.
      - **Kosakata:** *hour* = jam · *enough* = cukup · *exam* = ujian
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: a22
    tier: A
    type: choice
    objective: special-nouns
    prompt: The bacteria in the sample ____ grown quickly.
    choices: ['has', 'have']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The bacteria} {K: in the sample} {V: have grown} {K: quickly}.

      *bacteria* adalah **jamak** dari *bacterium*, jadi *have*.

      - **Arti:** Bakteri-bakteri dalam sampel itu tumbuh dengan cepat.
      - **Kosakata:** *bacteria* = bakteri (jamak) · *sample* = sampel · *grow* = tumbuh · *quickly* = dengan cepat
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html

  # ---------------------------------------------------------------- Tier B: format BEPT
  - id: b01
    tier: B
    type: choice
    objective: find-subject
    prompt: The effects of air pollution on children's health ____ been studied for decades.
    choices: ['has', 'have', 'having', 'to have']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The effects} {K: of air pollution on children's health} {V: have been studied} {K: for decades}.

      Coret *of air pollution on children's health*. Subject aslinya *The effects* (jamak), jadi *have*.

      - *has* → tunggal, mengikuti *health* yang hanya pengecoh.
      - *having* / *to have* → bukan verb utama.

      - **Arti:** Dampak polusi udara terhadap kesehatan anak-anak telah diteliti selama puluhan tahun.
      - **Kosakata:** *effect* = dampak · *pollution* = polusi · *health* = kesehatan · *study* = meneliti · *decade* = dekade, sepuluh tahun
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: b02
    tier: B
    type: choice
    objective: find-subject
    prompt: Mathematics, along with physics and chemistry, ____ required for engineering students.
    choices: ['are', 'being', 'is', 'were']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: Mathematics}, {K: along with physics and chemistry}, {V: is required} {K: for engineering students}.

      *along with...* (bersama dengan) adalah sisipan dan tidak dihitung. Subject-nya *Mathematics*, yaitu bidang ilmu *-ics*, jadi **tunggal**: *is*.

      - *are* / *were* → jamak, terkecoh oleh "physics and chemistry".
      - *being* → bukan verb utama.

      - **Arti:** Matematika, bersama fisika dan kimia, diwajibkan bagi mahasiswa teknik.
      - **Kosakata:** *along with* = bersama dengan · *chemistry* = kimia · *required* = diwajibkan · *engineering* = teknik
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: b03
    tier: B
    type: choice
    objective: indefinite
    prompt: One of the oldest universities in Indonesia ____ in Yogyakarta.
    choices: ['is located', 'locate', 'are located', 'locating']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: One} {K: of the oldest universities in Indonesia} {V: is located} {K: in Yogyakarta}.

      Subject-nya *One* (satu). *of the oldest universities* hanya keterangan, jadi **tunggal**. Universitas tidak "menempatkan" dirinya, melainkan "terletak", jadi bentuknya pasif: *is located*.

      - *are located* → jamak.
      - *locate* → aktif dan jamak.
      - *locating* → bukan verb.

      - **Arti:** Salah satu universitas tertua di Indonesia terletak di Yogyakarta.
      - **Kosakata:** *one of* = salah satu dari · *oldest* = tertua · *be located* = terletak
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: b04
    tier: B
    type: choice
    objective: compound
    prompt: Not only the players but also the coach ____ disappointed with the result.
    choices: ['were', 'are', 'have been', 'was']
    answer: D
    explanation: |
      **Kalimat lengkap:** {C: Not only} {S: the players} {C: but also} {S: the coach} {V: was} {O: disappointed} {K: with the result}.

      *Not only...but also* mengikuti subject **terdekat**: *the coach* (tunggal). Hanya *was* yang tunggal; *were, are, have been* semuanya jamak.

      - **Arti:** Bukan hanya para pemain, tetapi pelatihnya juga kecewa dengan hasilnya.
      - **Kosakata:** *not only...but also* = bukan hanya...tetapi juga · *coach* = pelatih · *disappointed* = kecewa · *result* = hasil
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: b05
    tier: B
    type: choice
    objective: indefinite
    prompt: Every book and magazine in the library ____ a barcode.
    choices: ['have', 'has', 'having', 'are having']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: Every book and magazine} {K: in the library} {V: has} {O: a barcode}.

      Biasanya *A and B* itu jamak. Tapi kalau diawali *every* atau *each*, artinya "setiap satu", jadi **tunggal**: *has*.

      - **Arti:** Setiap buku dan majalah di perpustakaan memiliki barcode.
      - **Kosakata:** *every* = setiap · *magazine* = majalah · *library* = perpustakaan
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: b06
    tier: B
    type: choice
    objective: special-nouns
    prompt: The committee ____ its decision next week.
    choices: ['announce', 'announcing', 'will announce', 'are announcing']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The committee} {V: will announce} {O: its decision} {K: next week}.

      Collective noun (*committee, team, family*) berisi banyak orang, tapi dalam bahasa Inggris Amerika (yang dipakai TOEFL) dihitung **satu kelompok**, sehingga tunggal. Petunjuk lain: *its* (miliknya, tunggal).

      - *announce* / *are announcing* → bentuk jamak.
      - *announcing* → bukan verb.
      - *will announce* → *will* + V1 cocok untuk subject apa pun, dan *next week* menunjukkan masa depan.

      - **Arti:** Panitia itu akan mengumumkan keputusannya minggu depan.
      - **Kosakata:** *committee* = panitia · *announce* = mengumumkan · *decision* = keputusan
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: b07
    tier: B
    type: choice
    objective: special-nouns
    prompt: Twenty dollars ____ too much to pay for a used textbook.
    choices: ['is', 'are', 'were', 'have been']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Twenty dollars} {V: is} {O: too much} {K: to pay for a used textbook}.

      Jumlah uang dihitung sebagai **satu jumlah** ("uang 20 dolar itu"), jadi tunggal: *is*.

      - **Arti:** Dua puluh dolar terlalu mahal untuk membayar buku pelajaran bekas.
      - **Kosakata:** *too much* = terlalu banyak/mahal · *pay for* = membayar · *used* = bekas · *textbook* = buku pelajaran
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: b08
    tier: B
    type: choice
    objective: special-nouns
    prompt: Many of the phenomena described in the article ____ not yet fully understood.
    choices: ['is', 'was', 'has', 'are']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: Many of the phenomena} {K: described in the article} {V: are not yet fully understood}.

      *phenomena* adalah **jamak** dari *phenomenon* (satu fenomena). *described in the article* = "yang dijelaskan dalam artikel" hanya keterangan. Jadi *are*.

      - **Arti:** Banyak fenomena yang dijelaskan dalam artikel itu belum sepenuhnya dipahami.
      - **Kosakata:** *phenomena* = fenomena (jamak) · *describe* = menjelaskan · *not yet* = belum · *fully* = sepenuhnya · *understood* = dipahami
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: b09
    tier: B
    type: choice
    style: error
    objective: find-subject
    prompt: 'The [[results]] of the experiment [[was]] [[published]] in [[a]] scientific journal.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The results} {K: of the experiment} {X: was} {V: published} {K: in a scientific journal}.

      Kata terdekat sebelum *was* adalah *experiment* (tunggal), dan itulah jebakannya. Subject aslinya *The results* (jamak), jadi seharusnya *were*.

      - **Perbaikan:** {S: The results} {K: of the experiment} {V: were published} {K: in a scientific journal}.
      - **Arti:** Hasil-hasil eksperimen itu diterbitkan di sebuah jurnal ilmiah.
      - **Kosakata:** *result* = hasil · *experiment* = eksperimen · *publish* = menerbitkan · *scientific journal* = jurnal ilmiah
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: b10
    tier: B
    type: choice
    style: error
    objective: indefinite
    prompt: 'Each [[of]] the [[candidates]] [[have]] to submit [[a]] research proposal.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: Each} {K: of the candidates} {X: have} {O: to submit a research proposal}.

      Subject-nya *Each* (masing-masing **satu**), bukan *candidates*. Jadi *has to*, bukan *have to*.

      - **Perbaikan:** {S: Each} {K: of the candidates} {V: has} {O: to submit a research proposal}.
      - **Arti:** Setiap kandidat harus menyerahkan proposal penelitian.
      - **Kosakata:** *candidate* = kandidat, calon · *submit* = menyerahkan · *research proposal* = proposal penelitian
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: b11
    tier: B
    type: choice
    style: error
    objective: quantity
    prompt: 'The number of [[tourists]] [[who]] [[visit]] Bali every year [[have]] increased.'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The number} {K: of tourists} [{C: who} {V: visit} {K: Bali every year}] {X: have} {V: increased}.

      Kalimat ini punya dua verb:

      - *visit* milik clause kecil *who visit Bali*. Ia mengikuti *tourists* (jamak), jadi *visit* **benar**.
      - *have increased* milik clause utama dengan subject *The number* (= jumlah, tunggal), jadi seharusnya *has increased*.

      - **Perbaikan:** {S: The number of tourists who visit Bali every year} {V: has increased}.
      - **Arti:** Jumlah wisatawan yang mengunjungi Bali setiap tahun telah meningkat.
      - **Kosakata:** *the number of* = jumlah · *tourist* = wisatawan · *visit* = mengunjungi · *increase* = meningkat
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: b12
    tier: B
    type: choice
    style: error
    objective: there
    prompt: 'Inside the old [[building]] [[there]] [[is]] [[several]] paintings by local artists.'
    answer: C
    explanation: |
      **Bedah kalimat:** {K: Inside the old building} there {X: is} {S: several paintings} {K: by local artists}.

      Pada pola *there is/are*, subject aslinya ada **setelah** verb: *several paintings* (jamak), jadi *are*.

      - **Perbaikan:** {K: Inside the old building} there {V: are} {S: several paintings} {K: by local artists}.
      - **Arti:** Di dalam gedung tua itu ada beberapa lukisan karya seniman lokal.
      - **Kosakata:** *inside* = di dalam · *painting* = lukisan · *local* = lokal, setempat · *artist* = seniman
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: b13
    tier: B
    type: choice
    style: error
    objective: find-subject
    prompt: 'The students, as well as their teacher, [[is]] [[going]] [[on]] [[the]] trip.'
    answer: A
    explanation: |
      **Bedah kalimat:** {S: The students}, {K: as well as their teacher}, {X: is} {V: going} {K: on the trip}.

      *as well as their teacher* = "dan juga guru mereka" adalah sisipan dan tidak dihitung. Subject aslinya *The students* (jamak), jadi *are going*.

      - **Perbaikan:** {S: The students}, {K: as well as their teacher}, {V: are going} {K: on the trip}.
      - **Arti:** Para siswa, dan juga guru mereka, akan pergi karyawisata.
      - **Kosakata:** *as well as* = dan juga · *go on a trip* = pergi berwisata/karyawisata
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: b14
    tier: B
    type: choice
    style: error
    objective: special-nouns
    prompt: 'Physics [[are]] [[often]] [[considered]] [[the most]] difficult subject in high school.'
    answer: A
    explanation: |
      **Bedah kalimat:** {S: Physics} {X: are} {K: often} {V: considered} {O: the most difficult subject} {K: in high school}.

      *Physics* (fisika) berakhiran -s, tapi itu nama **satu** bidang ilmu, jadi tunggal: *is*.

      - **Perbaikan:** {S: Physics} {V: is} {K: often} {V: considered} {O: the most difficult subject} {K: in high school}.
      - **Arti:** Fisika sering dianggap sebagai mata pelajaran paling sulit di SMA.
      - **Kosakata:** *physics* = fisika · *often* = sering · *consider* = menganggap · *difficult* = sulit · *high school* = SMA
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html

  - id: b15
    tier: B
    type: choice
    objective: find-subject
    prompt: The quality of the products made in these factories ____ improved significantly.
    choices: ['have', 'has', 'having', 'are']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The quality} {K: of the products made in these factories} {V: has improved} {K: significantly}.

      Coret *of the products made in these factories*. Subject aslinya *The quality* (kualitas, tunggal), jadi *has*.

      - *have* / *are* → jamak, terkecoh oleh *products*/*factories*.
      - *having* → bukan verb.

      - **Arti:** Kualitas produk yang dibuat di pabrik-pabrik ini telah meningkat secara signifikan.
      - **Kosakata:** *quality* = kualitas · *product* = produk · *factory* = pabrik · *improve* = meningkat · *significantly* = secara signifikan
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: b16
    tier: B
    type: choice
    objective: indefinite
    prompt: Each student and teacher ____ required to wear an ID card.
    choices: ['are', 'were', 'is', 'being']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: Each student and teacher} {V: is required} {O: to wear an ID card}.

      Biasanya *A and B* jamak, tapi *each* di depannya membuat artinya "setiap satu orang", jadi **tunggal**: *is*.

      - **Arti:** Setiap siswa dan guru diwajibkan memakai kartu identitas.
      - **Kosakata:** *each* = setiap · *be required to* = diwajibkan · *wear* = memakai
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: b17
    tier: B
    type: choice
    objective: there
    prompt: In the corner of the room ____ two old wooden chairs.
    choices: ['are', 'is', 'was', 'has']
    answer: A
    explanation: |
      **Kalimat lengkap:** {K: In the corner of the room} {V: are} {S: two old wooden chairs}.

      Ini kalimat **terbalik**: keterangan tempat di depan, lalu verb, lalu subject. Subject aslinya ada di belakang, yaitu *two old wooden chairs* (jamak), jadi *are*. Polanya sama dengan *there are*.

      - **Arti:** Di sudut ruangan ada dua kursi kayu tua.
      - **Kosakata:** *corner* = sudut · *wooden* = dari kayu · *chair* = kursi
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: b18
    tier: B
    type: choice
    objective: special-nouns
    prompt: The information in these documents ____ confidential.
    choices: ['are', 'were', 'have', 'is']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The information} {K: in these documents} {V: is} {O: confidential}.

      *information* adalah **uncountable**: tidak ada bentuk *informations*, dan selalu tunggal. *documents* ada di keterangan.

      - **Arti:** Informasi dalam dokumen-dokumen ini bersifat rahasia.
      - **Kosakata:** *information* = informasi · *document* = dokumen · *confidential* = rahasia
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: b19
    tier: B
    type: choice
    objective: indefinite
    prompt: Neither of the two answers ____ correct.
    choices: ['is', 'were', 'are', 'have']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Neither} {K: of the two answers} {V: is} {O: correct}.

      *Neither of* (tak satu pun dari keduanya) dalam bahasa Inggris formal diperlakukan **tunggal**, seperti *each of* dan *one of*. Ini beda dengan *neither A nor B*, yang mengikuti subject terdekat.

      - **Arti:** Tak satu pun dari kedua jawaban itu benar.
      - **Kosakata:** *neither of* = tak satu pun dari (dua) · *correct* = benar
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: b20
    tier: B
    type: choice
    objective: compound
    prompt: Mathematics and physics ____ my favorite subjects.
    choices: ['is', 'was', 'has been', 'are']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: Mathematics and physics} {V: are} {O: my favorite subjects}.

      Masing-masing tunggal, tapi digabung dengan *and* menjadi dua hal, jadi **jamak**. Petunjuk lain: *subjects* (jamak).

      - **Arti:** Matematika dan fisika adalah mata pelajaran favoritku.
      - **Kosakata:** *favorite* = favorit · *subject* = mata pelajaran
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: b21
    tier: B
    type: choice
    style: error
    objective: find-subject
    prompt: 'The [[economics]] department [[at]] the university [[offer]] [[several]] new courses.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The economics department} {K: at the university} {X: offer} {O: several new courses}.

      Subject-nya *department* (jurusan, tunggal). Kata *economics* di sini hanya menjelaskan jenis jurusannya. Jadi *offers*.

      - **Perbaikan:** {S: The economics department} {K: at the university} {V: offers} {O: several new courses}.
      - **Arti:** Jurusan ekonomi di universitas itu menawarkan beberapa mata kuliah baru.
      - **Kosakata:** *department* = jurusan · *offer* = menawarkan · *course* = mata kuliah
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: b22
    tier: B
    type: choice
    style: error
    objective: special-nouns
    prompt: '[[Statistics]] [[are]] a required [[course]] for [[all]] psychology majors.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: Statistics} {X: are} {O: a required course} {K: for all psychology majors}.

      *Statistics* sebagai nama **mata kuliah/bidang ilmu** itu tunggal. Petunjuk lain: *a required course* (satu mata kuliah).

      - **Perbaikan:** {S: Statistics} {V: is} {O: a required course} {K: for all psychology majors}.
      - **Arti:** Statistika adalah mata kuliah wajib bagi semua mahasiswa jurusan psikologi.
      - **Kosakata:** *statistics* = statistika · *required* = wajib · *major* = mahasiswa jurusan
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: b23
    tier: B
    type: choice
    style: error
    objective: quantity
    prompt: 'The [[number]] of [[students]] [[applying]] for the scholarship [[are]] higher this year.'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The number} {K: of students applying for the scholarship} {X: are} {O: higher} {K: this year}.

      *The number of* = **jumlah** (satu angka), jadi tunggal: *is*. Kata *higher* (lebih tinggi) juga menunjukkan bahwa yang dibicarakan angkanya.

      - **Perbaikan:** {S: The number} {K: of students applying for the scholarship} {V: is} {O: higher} {K: this year}.
      - **Arti:** Jumlah mahasiswa yang mendaftar beasiswa lebih tinggi tahun ini.
      - **Kosakata:** *apply for* = mendaftar · *scholarship* = beasiswa · *higher* = lebih tinggi
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: b24
    tier: B
    type: choice
    style: error
    objective: find-subject
    prompt: 'Several [[problems]] with the new software [[has]] been [[reported]] [[by]] users.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: Several problems} {K: with the new software} {X: has} {V: been reported} {K: by users}.

      Subject-nya *Several problems* (jamak). *software* yang menempel sebelum verb hanya keterangan. Jadi *have been reported*.

      - **Perbaikan:** {S: Several problems} {K: with the new software} {V: have been reported} {K: by users}.
      - **Arti:** Beberapa masalah pada perangkat lunak baru itu telah dilaporkan oleh pengguna.
      - **Kosakata:** *several* = beberapa · *software* = perangkat lunak · *report* = melaporkan · *user* = pengguna
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: b25
    tier: B
    type: choice
    style: error
    objective: indefinite
    prompt: 'Each [[of]] the houses on this street [[have]] a [[small]] [[garden]].'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: Each} {K: of the houses on this street} {X: have} {O: a small garden}.

      Subject-nya *Each* (masing-masing **satu**), bukan *houses*, jadi *has*.

      - **Perbaikan:** {S: Each} {K: of the houses on this street} {V: has} {O: a small garden}.
      - **Arti:** Setiap rumah di jalan ini memiliki kebun kecil.
      - **Kosakata:** *each of* = masing-masing dari · *street* = jalan · *garden* = kebun, taman
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html

  # ---------------------------------------------------------------- Tier C: kalimat panjang & jebakan
  - id: c01
    tier: C
    type: choice
    objective: find-subject
    prompt: The study of ancient languages, including Latin and Sanskrit, ____ scholars understand how modern languages developed.
    choices: ['help', 'helping', 'helps', 'have helped']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The study} {K: of ancient languages}, {K: including Latin and Sanskrit}, {V: helps} {O: scholars understand how modern languages developed}.

      Coret dua keterangan (*of ancient languages* dan *including Latin and Sanskrit*). Yang tersisa: *The study* (kajian, tunggal), jadi *helps*.

      - *help* / *have helped* → jamak, terkecoh oleh *languages*.
      - *helping* → bukan verb.

      - **Arti:** Kajian bahasa-bahasa kuno, termasuk Latin dan Sanskerta, membantu para ahli memahami bagaimana bahasa modern berkembang.
      - **Kosakata:** *study* = kajian · *ancient* = kuno · *including* = termasuk · *scholar* = ahli, sarjana · *develop* = berkembang
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: c02
    tier: C
    type: choice
    style: error
    objective: special-nouns
    prompt: 'The [[criteria]] used to select scholarship recipients [[is]] [[described]] in detail [[on]] the university website.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The criteria} {K: used to select scholarship recipients} {X: is} {V: described} {K: in detail on the university website}.

      *criteria* = bentuk jamak dari *criterion*. *used to select...* = "yang digunakan untuk memilih..." hanya keterangan. Jadi *are described*.

      - **Perbaikan:** {S: The criteria} {K: used to select scholarship recipients} {V: are described} {K: in detail on the university website}.
      - **Arti:** Kriteria yang digunakan untuk memilih penerima beasiswa dijelaskan secara rinci di situs web universitas.
      - **Kosakata:** *select* = memilih · *recipient* = penerima · *describe* = menjelaskan · *in detail* = secara rinci
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: c03
    tier: C
    type: choice
    objective: compound
    prompt: Either the director or her two assistants ____ responsible for approving the budget each year.
    choices: ['are', 'is', 'was', 'being']
    answer: A
    explanation: |
      **Kalimat lengkap:** {C: Either} {S: the director} {C: or} {S: her two assistants} {V: are} {O: responsible for approving the budget} {K: each year}.

      *Either...or* mengikuti subject **terdekat**: *her two assistants* (jamak). *each year* menunjukkan kebiasaan, jadi present tense: *are*.

      - *is* / *was* → tunggal, mengikuti *the director* yang letaknya jauh.
      - *being* → bukan verb.

      - **Arti:** Entah direktur atau kedua asistennya yang bertanggung jawab menyetujui anggaran setiap tahun.
      - **Kosakata:** *responsible for* = bertanggung jawab atas · *approve* = menyetujui · *budget* = anggaran
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: c04
    tier: C
    type: choice
    style: error
    objective: quantity
    prompt: 'A [[large]] number of [[volunteers]] from different countries [[has]] [[joined]] the program.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: A large number of volunteers} {K: from different countries} {X: has} {V: joined} {O: the program}.

      *A (large) number of* = "banyak / sejumlah besar", jadi yang dibicarakan para relawan (jamak). Seharusnya *have joined*.

      - **Perbaikan:** {S: A large number of volunteers} {K: from different countries} {V: have joined} {O: the program}.
      - **Arti:** Sejumlah besar relawan dari berbagai negara telah bergabung dengan program itu.
      - **Kosakata:** *volunteer* = relawan · *different* = berbeda, berbagai · *join* = bergabung
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: c05
    tier: C
    type: choice
    objective: find-subject
    prompt: What the researchers discovered about sleep patterns ____ many doctors.
    choices: ['surprised', 'surprising', 'have surprised', 'were surprised by']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: {C: What} the researchers discovered about sleep patterns} {V: surprised} {O: many doctors}.

      Subject-nya adalah **noun clause** (*What...patterns* = "apa yang ditemukan para peneliti"). Noun clause sebagai subject selalu **tunggal**.

      - *have surprised* / *were surprised by* → jamak (terkecoh oleh *researchers*/*patterns*), dan *were surprised by* juga membalik makna.
      - *surprising* → bukan verb.

      - **Arti:** Apa yang ditemukan para peneliti tentang pola tidur mengejutkan banyak dokter.
      - **Kosakata:** *researcher* = peneliti · *discover* = menemukan · *sleep pattern* = pola tidur · *surprise* = mengejutkan
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: c06
    tier: C
    type: choice
    style: error
    objective: quantity
    prompt: '[[Most]] of the information in these reports [[are]] [[based]] on [[interviews]].'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: Most of the information} {K: in these reports} {X: are} {V: based} {K: on interviews}.

      *Most of* → verb mengikuti noun **setelah of**, yaitu *information*. *information* tidak bisa dihitung (uncountable), jadi tunggal: *is*. *these reports* ada di keterangan lain dan tidak menentukan verb.

      - **Perbaikan:** {S: Most of the information} {K: in these reports} {V: is based} {K: on interviews}.
      - **Arti:** Sebagian besar informasi dalam laporan-laporan ini didasarkan pada wawancara.
      - **Kosakata:** *most of* = sebagian besar · *information* = informasi (uncountable) · *be based on* = didasarkan pada · *interview* = wawancara
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: c07
    tier: C
    type: choice
    objective: compound
    prompt: Neither the textbook nor the online lectures ____ the topic in enough detail.
    choices: ['explains', 'explaining', 'has explained', 'explain']
    answer: D
    explanation: |
      **Kalimat lengkap:** {C: Neither} {S: the textbook} {C: nor} {S: the online lectures} {V: explain} {O: the topic} {K: in enough detail}.

      Subject terdekat *the online lectures* (jamak), jadi *explain* (tanpa -s).

      - *explains* / *has explained* → tunggal, mengikuti *the textbook*.
      - *explaining* → bukan verb.

      - **Arti:** Baik buku pelajaran maupun kuliah daring tidak menjelaskan topik itu dengan cukup rinci.
      - **Kosakata:** *textbook* = buku pelajaran · *lecture* = kuliah · *explain* = menjelaskan · *enough* = cukup · *detail* = rincian
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: c08
    tier: C
    type: choice
    objective: compound
    prompt: Not only the students but also their parents ____ invited to the graduation ceremony.
    choices: ['were', 'was', 'has been', 'is']
    answer: A
    explanation: |
      **Kalimat lengkap:** {C: Not only} {S: the students} {C: but also} {S: their parents} {V: were invited} {K: to the graduation ceremony}.

      *Not only...but also* mengikuti subject **terdekat**: *their parents* (jamak), jadi *were*.

      - *was* / *has been* / *is* → semuanya tunggal.

      - **Arti:** Bukan hanya para mahasiswa, tetapi orang tua mereka juga diundang ke upacara wisuda.
      - **Kosakata:** *parents* = orang tua · *invite* = mengundang · *graduation ceremony* = upacara wisuda
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: c09
    tier: C
    type: choice
    style: error
    objective: find-subject
    prompt: 'The [[collection]] of rare manuscripts, which [[was]] donated by a private collector, [[attract]] [[many]] researchers.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The collection} {K: of rare manuscripts}, [{C: which} {V: was donated} {K: by a private collector}], {X: attract} {O: many researchers}.

      Subject utamanya *The collection* (koleksi, tunggal). *which was donated* benar karena juga merujuk ke *collection*. Verb utamanya harus *attracts*.

      - **Perbaikan:** … {V: attracts} {O: many researchers}.
      - **Arti:** Koleksi naskah langka itu, yang disumbangkan oleh seorang kolektor pribadi, menarik banyak peneliti.
      - **Kosakata:** *collection* = koleksi · *rare* = langka · *manuscript* = naskah · *donate* = menyumbangkan · *attract* = menarik
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: c10
    tier: C
    type: choice
    objective: find-subject
    prompt: Every one of the applicants who ____ interviewed last week has received an email.
    choices: ['was', 'has been', 'is', 'were']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: Every one} {K: of the applicants} [{C: who} {V: were interviewed} {K: last week}] {V: has received} {O: an email}.

      Ada dua verb dengan subject berbeda:

      - *who ____ interviewed* → *who* merujuk ke *the applicants* (para pelamar yang diwawancarai), jadi jamak: *were*.
      - *has received* → subject-nya *Every one* (setiap satu), jadi tunggal. Ini sudah benar di soal.

      - **Arti:** Setiap pelamar yang diwawancarai minggu lalu telah menerima email.
      - **Kosakata:** *applicant* = pelamar · *interview* = mewawancarai · *receive* = menerima
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: c11
    tier: C
    type: choice
    style: error
    objective: quantity
    prompt: 'Some of the furniture in the [[old]] offices [[were]] [[replaced]] [[last]] year.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: Some of the furniture} {K: in the old offices} {X: were} {V: replaced} {K: last year}.

      *Some of* → ikuti noun setelah *of*, yaitu *furniture* (perabot). *furniture* **uncountable** (tidak ada *furnitures*), jadi tunggal: *was replaced*. *offices* ada di keterangan lain.

      - **Perbaikan:** {S: Some of the furniture} {K: in the old offices} {V: was replaced} {K: last year}.
      - **Arti:** Sebagian perabot di kantor-kantor lama diganti tahun lalu.
      - **Kosakata:** *furniture* = perabot · *office* = kantor · *replace* = mengganti
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
  - id: c12
    tier: C
    type: choice
    objective: find-subject
    prompt: The economic growth of the region, along with its rising population, ____ new challenges for the local government.
    choices: ['create', 'creating', 'creates', 'have created']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The economic growth} {K: of the region}, {K: along with its rising population}, {V: creates} {O: new challenges} {K: for the local government}.

      Coret *of the region* dan sisipan *along with its rising population*. Subject aslinya *The economic growth* (pertumbuhan ekonomi, tunggal), jadi *creates*.

      - *create* / *have created* → jamak.
      - *creating* → bukan verb.

      - **Arti:** Pertumbuhan ekonomi wilayah itu, bersama populasinya yang terus bertambah, menciptakan tantangan baru bagi pemerintah daerah.
      - **Kosakata:** *economic growth* = pertumbuhan ekonomi · *region* = wilayah · *rising* = yang meningkat · *population* = populasi · *challenge* = tantangan · *local government* = pemerintah daerah
    source: https://owl.purdue.edu/owl/general_writing/grammar/subject_verb_agreement.html
---

# Subject-Verb Agreement

Di Written Expression, kesalahan **agreement** adalah salah satu yang paling sering diuji: verb tunggal
dipakai untuk subject jamak, atau sebaliknya. Prinsipnya hanya satu: **verb mengikuti subject asli**.
Yang membuat sulit adalah subject asli itu sering "disembunyikan" pembuat soal.

> [!NOTE]
> Label warna sama seperti di modul *Subject & Verb*: {S: S} subject · {V: V} verb · {O: O} object/pelengkap ·
> {C: C} connector · {K: K} keterangan · {X: X} bagian yang salah.

## Di BEPT muncul seperti ini

**Written Expression:**

> The *results* (A) of the experiment *was* (B) *published* (C) in *a* (D) scientific journal.

Bedah kalimatnya:

{S: The results} {K: of the experiment} {X: was} {V: published} {K: in a scientific journal}.

1. Cari verb-nya: *was published* (diterbitkan).
2. **Apa** yang diterbitkan? Hasilnya, yaitu *The results* (jamak).
3. *of the experiment* hanya keterangan. Kata *experiment* (tunggal) yang menempel tepat sebelum *was* adalah jebakannya.
4. Subject jamak butuh *were*. Yang salah: **(B)**.

*Arti: Hasil-hasil eksperimen itu diterbitkan di sebuah jurnal ilmiah.*

## Aturan dasar: -s jungkat-jungkit

```text
noun  tanpa -s  →  verb  pakai -s     The student  studies.   (Siswa itu belajar.)
noun  pakai -s  →  verb  tanpa -s     The students study.     (Para siswa belajar.)
```

`-s` pada **noun** berarti jamak, sedangkan `-s` pada **verb** berarti tunggal. Jadi biasanya hanya
salah satu yang memakai -s.

| Tunggal | Jamak |
|---|---|
| is · was · has · does · V1+s | are · were · have · do · V1 |

> [!WARNING]
> Aturan jungkat-jungkit hanya berlaku untuk noun beraturan. Noun seperti *people* (orang-orang),
> *children* (anak-anak), *criteria* (kriteria), dan *phenomena* (fenomena) sudah jamak walau tanpa -s.
> Sebaliknya, *news* (berita), *physics* (fisika), dan *economics* (ekonomi) tunggal walau berakhiran -s.

## Langkah 1: temukan subject aslinya

Coret semua keterangan {K: K}, lalu lihat apa yang tersisa:

| Pengganggu | Contoh | Arti | Subject asli |
|---|---|---|---|
| Prepositional phrase | {S: The list} {K: of books} {V: is} {O: long}. | Daftar bukunya panjang. | list |
| Interrupting phrase | {S: The professor}, {K: together with her students}, {V: visits} {O: the museum}. | Profesor itu, bersama mahasiswanya, mengunjungi museum. | professor |
| Keterangan V3 | {S: The reports} {K: prepared by the team} {V: contain} {O: errors}. | Laporan yang disiapkan tim itu memuat kesalahan. | reports |

Interrupting phrase yang paling sering muncul: *together with* (bersama), *along with* (bersama dengan),
*as well as* (dan juga), *in addition to* (selain), *accompanied by* (ditemani oleh), *including* (termasuk).

```mermaid
flowchart TD
  A["Lihat verb yang diuji"] --> B["Coret keterangan K dan bagian di antara koma"]
  B --> C["Noun yang tersisa di depan = subject asli"]
  C --> D{"Ada each / every / one of?"}
  D -->|ya| E["Tunggal"]
  D -->|tidak| F{"Subject gabungan?"}
  F -->|dengan and| G["Jamak"]
  F -->|or / nor / either / neither / not only| H["Ikuti subject terdekat"]
  F -->|tidak| I["Cek noun menipu dan ekspresi jumlah"]
```

## Langkah 2: aturan khusus

### Selalu tunggal

| Kelompok | Contoh | Arti |
|---|---|---|
| Indefinite pronoun | {S: Everyone} {V: is} {O: here}. | Semua orang ada di sini. |
| each / every + noun | {S: Every student} {V: has} {O: a locker}. | Setiap siswa punya loker. |
| each of / one of + noun jamak | {S: One} {K: of the reasons} {V: is} {O: cost}. | Salah satu alasannya adalah biaya. |
| Bidang ilmu -ics | {S: Statistics} {V: is} {O: difficult}. | Statistika itu sulit. |
| Uang, jarak, waktu | {S: Six weeks} {V: was} {O: enough}. | Enam minggu sudah cukup. |
| Collective noun (gaya Amerika) | {S: The team} {V: has} {O: a new coach}. | Tim itu punya pelatih baru. |
| Noun clause / gerund sebagai subject | {S: Reading novels} {V: is} {O: fun}. | Membaca novel itu menyenangkan. |
| Uncountable noun | {S: The equipment} {V: is} {O: new}. | Peralatannya baru. |

Indefinite pronoun lainnya: *everybody, everything, someone, somebody, anyone, anything, no one,
nobody, nothing, each*.

### Selalu jamak

| Kelompok | Contoh | Arti |
|---|---|---|
| Subject + **and** + subject | {S: The teacher and the students} {V: are} {O: ready}. | Guru dan para siswa sudah siap. |
| a number of + noun jamak | {S: A number of students} {V: are} {O: absent}. | Sejumlah siswa tidak hadir. |
| several, many, few, both + noun jamak | {S: Several books} {V: are} {O: missing}. | Beberapa buku hilang. |
| Noun jamak tak beraturan | {S: The children} {V: are} {O: asleep}. | Anak-anak sudah tidur. |
| Noun jamak Latin/Yunani | {S: The criteria} {V: are} {O: clear}. | Kriterianya jelas. |

Noun jamak yang sering muncul: *people, children, men, women, feet, teeth, mice, criteria (criterion),
phenomena (phenomenon), bacteria (bacterium), analyses (analysis), theses (thesis), crises (crisis)*.

### Tergantung noun lain

| Pola | Aturan | Contoh | Arti |
|---|---|---|---|
| the number of + noun | Selalu **tunggal** (satu angka) | {S: The number of visitors} {V: has increased}. | Jumlah pengunjung telah meningkat. |
| some / most / all / half of + noun | Ikuti noun **setelah of** | {S: Some of the water} {V: is} {O: dirty}. | Sebagian airnya kotor. |
| | | {S: Some of the cakes} {V: are} {O: gone}. | Sebagian kuenya sudah habis. |
| or · nor · either...or · neither...nor · not only...but also | Ikuti subject **terdekat** | {C: Neither} {S: the students} {C: nor} {S: the teacher} {V: was} {O: there}. | Baik siswa maupun gurunya tidak ada di sana. |
| there is / there are | Ikuti noun **setelah verb** | There {V: are} {S: several reasons}. | Ada beberapa alasan. |

> [!TIP]
> Bedakan **a** number of dengan **the** number of. *A number of* (= sejumlah, beberapa) berarti jamak,
> sedangkan *the number of* (= jumlah) berarti tunggal. Pasangan ini muncul di hampir setiap paket soal
> TOEFL.

## Jebakan yang sering muncul

| Jebakan | ❌ Salah | ✅ Benar | Arti |
|---|---|---|---|
| Noun terdekat bukan subject | {S: The quality} {K: of the products} {X: are} {O: high}. | {S: The quality} {K: of the products} {V: is} {O: high}. | Kualitas produknya tinggi. |
| Dua verb dalam satu kalimat | {S: The number} {K: of tourists who visit Bali} {X: have} {V: grown}. | {S: The number} {K: of tourists who visit Bali} {V: has grown}. | Jumlah wisatawan yang mengunjungi Bali telah bertambah. |
| Each/every + A and B | {S: Every book and magazine} {X: have} {O: a code}. | {S: Every book and magazine} {V: has} {O: a code}. | Setiap buku dan majalah punya kode. |
| Subject di belakang verb | There {X: is} {S: many problems}. | There {V: are} {S: many problems}. | Ada banyak masalah. |
| -ics / uang / jarak / waktu | {S: Ten dollars} {X: are} {O: enough}. | {S: Ten dollars} {V: is} {O: enough}. | Sepuluh dolar sudah cukup. |

Pada baris kedua, *who visit* tetap benar karena mengikuti *tourists*. Yang diuji adalah verb utama
untuk *The number*.

## Ringkasan satu layar

| Situasi | Verb |
|---|---|
| Noun asli tunggal (abaikan *of...*, *together with...*) | tunggal |
| everyone / each / every / one of | tunggal |
| the number of · -ics · uang/jarak/waktu · uncountable · collective | tunggal |
| A and B · a number of · people/criteria/phenomena | jamak |
| or / nor / either / neither / not only...but also | ikuti yang terdekat |
| some / most / all of + X · there is/are + X | ikuti X |
