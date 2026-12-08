---
format: 1
id: bept-adjective-clause
course:
  slug: bept
  title: BEPT
  description: Persiapan Brawijaya English Proficiency Test (format TOEFL ITP) — Structure & Written Expression, Reading, Listening.
title: Adjective Clause & Bentuk Pendeknya
summary: Clause yang menjelaskan noun (who, which, that, whom, whose, where, when). Memilih relative pronoun, tidak mengulang subject/object, preposition + which/whom, dan bentuk pendeknya.
order: 6
version: 1
status: draft
updated: '2026-12-08'
quiz:
  A: 15
  B: 10
  C: 7
objectives:
  - id: rel-pronoun
    text: 'Memilih who / which / that / whom sesuai noun (orang atau benda) dan posisinya (subject atau object)'
  - id: no-repeat
    text: 'Tidak mengulang subject atau object yang sudah digantikan relative pronoun (which I bought it ❌)'
  - id: whose
    text: 'Memakai whose + noun untuk kepemilikan'
  - id: prep-rel
    text: 'Memakai where / when / why dan preposition + which / whom (in which, to whom)'
  - id: reduced
    text: 'Bentuk pendek (V-ing, V3, the first to V) dan aturan koma (non-restrictive tidak memakai that)'
sources:
  - title: ETS — TOEFL ITP Test Content (Structure and Written Expression)
    url: https://www.ets.org/toefl/itp/test-content.html
  - title: Purdue OWL — That vs. Which
    url: https://owl.purdue.edu/owl/general_writing/grammar/that_vs_which.html
  - title: Purdue OWL — Commas with Nonessential Elements
    url: https://owl.purdue.edu/owl/general_writing/punctuation/commas/commas_with_nonessential_elements.html
  - title: Wikipedia — English relative clauses
    url: https://en.wikipedia.org/wiki/English_relative_clauses
questions:
  # ---------------------------------------------------------------- Tier A: mengenali pola
  - id: a01
    tier: A
    type: choice
    objective: rel-pronoun
    prompt: The woman ____ lives next door is a nurse.
    choices: ['who', 'which']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The woman} [{C: who} {V: lives} {K: next door}] {V: is} {O: a nurse}.

      Noun yang dijelaskan adalah **orang** (*the woman*), jadi pakai *who*. *who* sekaligus menjadi subject untuk *lives*.

      - *which* → hanya untuk benda atau hewan.

      - **Arti:** Perempuan yang tinggal di sebelah rumah adalah seorang perawat.
      - **Kosakata:** *next door* = di sebelah rumah · *nurse* = perawat
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: a02
    tier: A
    type: choice
    objective: rel-pronoun
    prompt: The book ____ I borrowed was very interesting.
    choices: ['who', 'which']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The book} [{C: which} {S: I} {V: borrowed}] {V: was} {O: very interesting}.

      Noun-nya **benda** (*the book*), jadi pakai *which*. Di sini *which* menjadi object dari *borrowed* (aku meminjam **buku itu**).

      - **Arti:** Buku yang aku pinjam sangat menarik.
      - **Kosakata:** *borrow* = meminjam · *interesting* = menarik
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: a03
    tier: A
    type: choice
    objective: rel-pronoun
    prompt: The man ____ we met yesterday is a famous writer.
    choices: ['whom', 'whose']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The man} [{C: whom} {S: we} {V: met} {K: yesterday}] {V: is} {O: a famous writer}.

      Di dalam clause sudah ada subject (*we*), jadi orang itu menjadi **object** dari *met*. Untuk orang sebagai object, pakai *whom* (bisa juga *who* atau *that* dalam gaya informal).

      - *whose* → untuk kepemilikan, harus diikuti noun (*whose book*).

      - **Arti:** Pria yang kami temui kemarin adalah penulis terkenal.
      - **Kosakata:** *meet* (V2 *met*) = bertemu · *famous* = terkenal · *writer* = penulis
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: a04
    tier: A
    type: choice
    objective: whose
    prompt: The student ____ phone was stolen reported it to the police.
    choices: ['who', 'whose']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The student} [{C: whose} {S: phone} {V: was stolen}] {V: reported} {O: it} {K: to the police}.

      Ponsel **milik** siswa itu yang dicuri → kepemilikan → *whose* + noun (*whose phone*).

      - *who phone* → *who* tidak bisa langsung diikuti noun.

      - **Arti:** Siswa yang ponselnya dicuri melaporkannya ke polisi.
      - **Kosakata:** *steal* (V3 *stolen*) = mencuri · *report* = melaporkan · *police* = polisi
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: a05
    tier: A
    type: choice
    objective: prep-rel
    prompt: This is the house ____ I was born.
    choices: ['which', 'where']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: This} {V: is} {O: the house} [{C: where} {S: I} {V: was born}].

      Clause *I was born* sudah lengkap. Yang dibutuhkan adalah keterangan **tempat** → *where* (= *in which*).

      - *which* → harus menjadi subject atau object clause, padahal clause-nya sudah lengkap. Bisa benar kalau ditulis *which I was born **in***.

      - **Arti:** Ini rumah tempat aku dilahirkan.
      - **Kosakata:** *house* = rumah · *be born* = lahir
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: a06
    tier: A
    type: choice
    objective: prep-rel
    prompt: I still remember the day ____ we first met.
    choices: ['where', 'when']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: I} {K: still} {V: remember} {O: the day} [{C: when} {S: we} {K: first} {V: met}].

      Noun-nya adalah **waktu** (*the day*), dan clause *we first met* sudah lengkap → *when*.

      - *where* → untuk tempat.

      - **Arti:** Aku masih ingat hari ketika kita pertama kali bertemu.
      - **Kosakata:** *remember* = ingat · *first* = pertama kali
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: a07
    tier: A
    type: choice
    objective: no-repeat
    prompt: 'Diagnosis kalimat ini: *The movie that we watched it last night was boring.*'
    choices: ['Kurang verb', 'Kurang connector', 'Sudah benar', 'Object ganda (it berlebih)']
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The movie} [{C: that} {S: we} {V: watched} {X: it} {K: last night}] {V: was} {O: boring}.

      *that* sudah menggantikan *the movie* sebagai object dari *watched*. Menambahkan *it* membuat object-nya dobel.

      - **Perbaikan:** {S: The movie} [{C: that} {S: we} {V: watched} {K: last night}] {V: was} {O: boring}.
      - **Arti:** Film yang kami tonton tadi malam membosankan.
      - **Kosakata:** *watch* = menonton · *last night* = tadi malam · *boring* = membosankan
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: a08
    tier: A
    type: choice
    objective: reduced
    prompt: 'Bentuk pendek yang benar dari *The man who is sitting there is my uncle* adalah ...'
    choices: ['The man sat there is my uncle.', 'The man is sitting there is my uncle.', 'The man who sitting there is my uncle.', 'The man sitting there is my uncle.']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The man} {K: sitting there} {V: is} {O: my uncle}.

      Untuk memendekkan, buang **who + be** sekaligus: *who is sitting* → *sitting*.

      - (A) *sat* → V2, jadi verb kedua tanpa connector.
      - (B) *is sitting* → verb kedua tanpa connector.
      - (C) *who sitting* → connector tanpa verb lengkap.

      - **Arti:** Pria yang duduk di sana adalah pamanku.
      - **Kosakata:** *sit* = duduk · *uncle* = paman
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: a09
    tier: A
    type: choice
    objective: reduced
    prompt: Jakarta, ____ is the capital of Indonesia, is very crowded.
    choices: ['which', 'that', 'who', 'where']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Jakarta}, [{C: which} {V: is} {O: the capital of Indonesia}], {V: is} {O: very crowded}.

      Clause di antara koma adalah **informasi tambahan** (non-restrictive). Di posisi ini hanya boleh *which* (benda) atau *who* (orang). **that tidak boleh dipakai setelah koma.**

      - *who* → untuk orang.
      - *where* → clause-nya harus sudah lengkap tanpa *where*, padahal *is* butuh subject.

      - **Arti:** Jakarta, yang merupakan ibu kota Indonesia, sangat padat.
      - **Kosakata:** *capital* = ibu kota · *crowded* = padat
    source: https://owl.purdue.edu/owl/general_writing/grammar/that_vs_which.html
  - id: a10
    tier: A
    type: choice
    objective: no-repeat
    prompt: The teacher ____ taught us English moved to Bali.
    choices: ['he', 'who he', 'who', 'whom']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The teacher} [{C: who} {V: taught} {O: us English}] {V: moved} {K: to Bali}.

      2 verb (*taught*, *moved*) → butuh 1 connector. *who* menjadi connector sekaligus subject untuk *taught*.

      - *he* → tanpa connector, subject ganda.
      - *who he* → subject ganda di dalam clause.
      - *whom* → bentuk object, padahal di sini posisinya subject.

      - **Arti:** Guru yang mengajari kami bahasa Inggris pindah ke Bali.
      - **Kosakata:** *teach* (V2 *taught*) = mengajar · *move* = pindah
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: a11
    tier: A
    type: choice
    objective: prep-rel
    prompt: The person to ____ I spoke was very helpful.
    choices: ['who', 'which', 'that', 'whom']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The person} [{K: to whom} {S: I} {V: spoke}] {V: was} {O: very helpful}.

      Setelah **preposition** (*to*), pakai *whom* untuk orang dan *which* untuk benda. *who* dan *that* tidak boleh langsung setelah preposition.

      - **Arti:** Orang yang aku ajak bicara sangat membantu.
      - **Kosakata:** *speak to* = berbicara dengan · *helpful* = membantu, suka menolong
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: a12
    tier: A
    type: choice
    objective: whose
    prompt: Fungsi *whose* dalam adjective clause adalah menunjukkan ...
    choices: ['tempat', 'waktu', 'kepemilikan', 'alasan']
    answer: C
    explanation: |
      *whose* = "yang ... -nya", menunjukkan **kepemilikan**, dan selalu diikuti noun.

      - {S: The girl} [{C: whose} {S: bag} {V: was lost}] {V: cried}.

      Tempat = *where*, waktu = *when*, alasan = *why*.

      - **Arti:** Gadis yang tasnya hilang itu menangis.
      - **Kosakata:** *bag* = tas · *lose* (V3 *lost*) = kehilangan · *cry* = menangis
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: a13
    tier: A
    type: choice
    objective: no-repeat
    prompt: 'Diagnosis kalimat ini: *The students who passed the exam they received certificates.*'
    choices: ['Kurang verb', 'Kurang connector', 'Subject ganda', 'Sudah benar']
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The students} [{C: who} {V: passed} {O: the exam}] {X: they} {V: received} {O: certificates}.

      Subject utama adalah *The students* (beserta adjective clause-nya). *they* mengulang subject yang sama.

      - **Perbaikan:** {S: The students} [{C: who} {V: passed} {O: the exam}] {V: received} {O: certificates}.
      - **Arti:** Para siswa yang lulus ujian menerima sertifikat.
      - **Kosakata:** *pass* = lulus · *receive* = menerima · *certificate* = sertifikat
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: a14
    tier: A
    type: choice
    objective: reduced
    prompt: She was the only student ____ the scholarship.
    choices: ['to receive', 'received']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: She} {V: was} {O: the only student} {K: to receive the scholarship}.

      Setelah **the first / the last / the only / the second**, adjective clause dipendekkan menjadi **to + V1**: *the only student who received* → *the only student to receive*.

      - *received* → verb kedua tanpa connector.

      - **Arti:** Dia adalah satu-satunya siswa yang menerima beasiswa itu.
      - **Kosakata:** *the only* = satu-satunya · *receive* = menerima · *scholarship* = beasiswa
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: a15
    tier: A
    type: choice
    objective: prep-rel
    prompt: The city ____ she grew up has changed a lot.
    choices: ['which', 'that', 'in which', 'whom']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The city} [{K: in which} {S: she} {V: grew up}] {V: has changed} {K: a lot}.

      Clause *she grew up* sudah lengkap. Yang dibutuhkan adalah keterangan tempat: *in which* (= *where*).

      - *which* / *that* → hanya benar kalau clause-nya kehilangan subject/object, atau kalau ada *in* di akhir (*which she grew up in*).
      - *whom* → untuk orang.

      - **Arti:** Kota tempat dia dibesarkan telah banyak berubah.
      - **Kosakata:** *grow up* (V2 *grew up*) = tumbuh besar · *change* = berubah · *a lot* = banyak
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: a16
    tier: A
    type: choice
    objective: rel-pronoun
    prompt: 'Diagnosis kalimat ini: *The phone which I bought last week is already broken.*'
    choices: ['Kurang subject', 'Kurang verb', 'Subject ganda', 'Sudah benar']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The phone} [{C: which} {S: I} {V: bought} {K: last week}] {V: is} {K: already} {O: broken}.

      2 verb (*bought*, *is*), 1 connector (*which*). *which* menggantikan *the phone* sebagai object dari *bought*, dan tidak ada *it* tambahan. Lengkap.

      - **Arti:** Ponsel yang aku beli minggu lalu sudah rusak.
      - **Kosakata:** *buy* (V2 *bought*) = membeli · *already* = sudah · *broken* = rusak
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: a17
    tier: A
    type: choice
    objective: reduced
    prompt: 'Bentuk pendek yang benar dari *The bridge which was built in 2009 ...* adalah ...'
    choices: ['The bridge building in 2009', 'The bridge was built in 2009', 'The bridge which built in 2009', 'The bridge built in 2009']
    answer: D
    explanation: |
      **Bentuk pendek:** {S: The bridge} {K: built in 2009} ...

      Buang **which + be**: *which was built* → *built* (V3, pasif).

      - *building* → maknanya aktif (jembatan yang membangun).
      - *was built* → menjadi verb utama, bukan keterangan.
      - *which built* → maknanya aktif.

      - **Arti:** Jembatan yang dibangun pada tahun 2009 ...
      - **Kosakata:** *bridge* = jembatan · *build* (V3 *built*) = membangun
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: a18
    tier: A
    type: choice
    objective: whose
    prompt: The company ____ products are sold worldwide is based in Surabaya.
    choices: ['which', 'that', 'whose', 'who']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The company} [{C: whose} {S: products} {V: are sold} {K: worldwide}] {V: is based} {K: in Surabaya}.

      Produk **milik** perusahaan → *whose products*. *whose* juga boleh untuk benda (perusahaan, negara, buku).

      - *which* / *that* / *who* → tidak bisa langsung diikuti noun untuk makna kepemilikan.

      - **Arti:** Perusahaan yang produknya dijual di seluruh dunia itu berpusat di Surabaya.
      - **Kosakata:** *product* = produk · *worldwide* = di seluruh dunia · *be based in* = berpusat di
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: a19
    tier: A
    type: choice
    objective: prep-rel
    prompt: This is the restaurant ____ I told you about.
    choices: ['that', 'where', 'about which', 'which about']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: This} {V: is} {O: the restaurant} [{C: that} {S: I} {V: told} {O: you} {K: about}].

      Preposition *about* sudah ada di akhir clause, jadi relative pronoun-nya cukup *that* (atau *which*): *told you about **it*** → *that I told you about*.

      - *where* → *about* jadi menggantung tanpa object.
      - *about which* → *about* jadi dobel (di depan dan di akhir).
      - *which about* → susunan salah.

      - **Arti:** Ini restoran yang aku ceritakan kepadamu.
      - **Kosakata:** *restaurant* = restoran · *tell about* = bercerita tentang
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: a20
    tier: A
    type: choice
    objective: reduced
    prompt: Kalimat mana yang tanda bacanya **benar**?
    choices: ['My father who is a doctor works in Malang.', 'My father, who is a doctor, works in Malang.', 'My father, that is a doctor, works in Malang.', 'My father, who is a doctor works in Malang.']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: My father}, [{C: who} {V: is} {O: a doctor}], {V: works} {K: in Malang}.

      Ayahku cuma satu, jadi *who is a doctor* hanyalah **informasi tambahan** dan harus diapit **dua koma**.

      - (A) tanpa koma → seolah-olah ada beberapa ayah, lalu dipilih yang dokter.
      - (C) *that* tidak boleh setelah koma.
      - (D) koma penutupnya hilang.

      - **Arti:** Ayahku, yang seorang dokter, bekerja di Malang.
      - **Kosakata:** *doctor* = dokter · *work* = bekerja
    source: https://owl.purdue.edu/owl/general_writing/punctuation/commas/commas_with_nonessential_elements.html

  # ---------------------------------------------------------------- Tier B: format BEPT
  - id: b01
    tier: B
    type: choice
    objective: rel-pronoun
    prompt: The Mahakam River, ____ flows through East Kalimantan, is home to the rare Irrawaddy dolphin.
    choices: ['that', 'it', 'who', 'which']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The Mahakam River}, [{C: which} {V: flows} {K: through East Kalimantan}], {V: is} {O: home} {K: to the rare Irrawaddy dolphin}.

      Clause di antara koma adalah informasi tambahan tentang **benda** (sungai) → *which*.

      - *that* → tidak boleh setelah koma.
      - *it* → tanpa connector, jadi ada 2 verb tanpa penghubung.
      - *who* → untuk orang.

      - **Arti:** Sungai Mahakam, yang mengalir melalui Kalimantan Timur, adalah habitat pesut Mahakam yang langka.
      - **Kosakata:** *flow* = mengalir · *be home to* = menjadi habitat bagi · *rare* = langka · *dolphin* = lumba-lumba
    source: https://owl.purdue.edu/owl/general_writing/grammar/that_vs_which.html
  - id: b02
    tier: B
    type: choice
    objective: reduced
    prompt: Marie Curie was the first woman ____ a Nobel Prize.
    choices: ['won', 'she won', 'to win', 'winning']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: Marie Curie} {V: was} {O: the first woman} {K: to win a Nobel Prize}.

      Setelah *the first* + noun, adjective clause dipendekkan menjadi **to + V1**.

      - *won* / *she won* → verb kedua tanpa connector.
      - *winning* → setelah *the first* yang baku adalah *to win*.

      - **Arti:** Marie Curie adalah perempuan pertama yang memenangkan Hadiah Nobel.
      - **Kosakata:** *the first* = yang pertama · *win* = memenangkan · *prize* = hadiah
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: b03
    tier: B
    type: choice
    objective: whose
    prompt: The scientist ____ research led to the new vaccine received many awards.
    choices: ['who', 'which', 'whom', 'whose']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The scientist} [{C: whose} {S: research} {V: led} {K: to the new vaccine}] {V: received} {O: many awards}.

      Penelitian **milik** ilmuwan itu → *whose research*.

      - *who* / *whom* / *which* → tidak bisa langsung diikuti noun dengan makna "yang ...-nya".

      - **Arti:** Ilmuwan yang penelitiannya menghasilkan vaksin baru itu menerima banyak penghargaan.
      - **Kosakata:** *research* = penelitian · *lead to* (V2 *led*) = menghasilkan, mengarah ke · *vaccine* = vaksin · *award* = penghargaan
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: b04
    tier: B
    type: choice
    objective: prep-rel
    prompt: The village ____ my grandparents lived was destroyed by the flood.
    choices: ['which', 'whom', 'what', 'where']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The village} [{C: where} {S: my grandparents} {V: lived}] {V: was destroyed} {K: by the flood}.

      Clause *my grandparents lived* sudah lengkap, dan noun-nya **tempat** → *where*.

      - *which* → clause-nya harus kehilangan S/O (atau ditambah *in* di akhir).
      - *whom* → orang. *what* → bukan relative pronoun untuk noun.

      - **Arti:** Desa tempat kakek-nenekku tinggal hancur oleh banjir.
      - **Kosakata:** *village* = desa · *grandparents* = kakek-nenek · *destroy* = menghancurkan · *flood* = banjir
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: b05
    tier: B
    type: choice
    objective: rel-pronoun
    prompt: The students ____ the teacher praised were very happy.
    choices: ['whose', 'which', 'where', 'whom']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The students} [{C: whom} {S: the teacher} {V: praised}] {V: were} {O: very happy}.

      Di dalam clause sudah ada subject (*the teacher*). Para siswa menjadi **object** dari *praised* → *whom*.

      - *whose* → harus diikuti noun milik.
      - *which* → untuk benda.
      - *where* → clause-nya harus lengkap, padahal *praised* kehilangan object.

      - **Arti:** Para siswa yang dipuji guru itu sangat senang.
      - **Kosakata:** *praise* = memuji · *happy* = senang
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: b06
    tier: B
    type: choice
    objective: reduced
    prompt: Bali, ____ is famous for its beaches, attracts millions of tourists every year.
    choices: ['that', 'which', 'where', 'what']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: Bali}, [{C: which} {V: is} {O: famous} {K: for its beaches}], {V: attracts} {O: millions of tourists} {K: every year}.

      Informasi tambahan di antara koma → *which*. *is* butuh subject, dan *which* yang menjadi subject-nya.

      - *that* → tidak boleh setelah koma.
      - *where* → *is* jadi tidak punya subject.
      - *what* → bukan relative pronoun untuk noun.

      - **Arti:** Bali, yang terkenal dengan pantainya, menarik jutaan wisatawan setiap tahun.
      - **Kosakata:** *famous for* = terkenal dengan · *beach* = pantai · *attract* = menarik · *million* = juta
    source: https://owl.purdue.edu/owl/general_writing/grammar/that_vs_which.html
  - id: b07
    tier: B
    type: choice
    objective: reduced
    prompt: The report ____ by the committee contained several errors.
    choices: ['preparing', 'was prepared', 'which prepared', 'prepared']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The report} {K: prepared by the committee} {V: contained} {O: several errors}.

      Bentuk pendek dari *which was prepared*. Laporan **disiapkan** (pasif, ada *by*) → V3 *prepared*.

      - *preparing* / *which prepared* → maknanya aktif (laporan yang menyiapkan).
      - *was prepared* → verb kedua tanpa connector.

      - **Arti:** Laporan yang disiapkan oleh panitia itu memuat beberapa kesalahan.
      - **Kosakata:** *report* = laporan · *prepare* = menyiapkan · *committee* = panitia · *error* = kesalahan
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: b08
    tier: B
    type: choice
    objective: prep-rel
    prompt: The reason ____ he resigned has never been explained.
    choices: ['which', 'where', 'when', 'why']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The reason} [{C: why} {S: he} {V: resigned}] {V: has never been explained}.

      Setelah *the reason*, clause lengkap memakai *why* (alasan mengapa).

      - *which* → clause *he resigned* sudah lengkap.
      - *where* / *when* → untuk tempat dan waktu.

      - **Arti:** Alasan mengapa dia mengundurkan diri tidak pernah dijelaskan.
      - **Kosakata:** *reason* = alasan · *resign* = mengundurkan diri · *explain* = menjelaskan
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: b09
    tier: B
    type: choice
    objective: rel-pronoun
    prompt: Dr. Sutomo, ____ found Budi Utomo in 1908, was a pioneer of the national movement.
    choices: ['which helped', 'helped', 'he helped', 'who helped']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: Dr. Sutomo}, [{C: who} {V: helped found} {O: Budi Utomo} {K: in 1908}], {V: was} {O: a pioneer} {K: of the national movement}.

      Verb utama *was* sudah ada. Informasi tambahan tentang **orang** → *who* + verb.

      - *which* → untuk benda.
      - *helped* / *he helped* → verb kedua tanpa connector.

      - **Arti:** Dr. Sutomo, yang ikut mendirikan Budi Utomo pada tahun 1908, adalah pelopor pergerakan nasional.
      - **Kosakata:** *help found* = ikut mendirikan · *pioneer* = pelopor · *national movement* = pergerakan nasional
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: b10
    tier: B
    type: choice
    objective: prep-rel
    prompt: The tool with ____ ancient people cut stone was found near the river.
    choices: ['that', 'which', 'who', 'what']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The tool} [{K: with which} {S: ancient people} {V: cut} {O: stone}] {V: was found} {K: near the river}.

      Setelah preposition (*with*) untuk benda → *which*.

      - *that* → tidak boleh langsung setelah preposition.
      - *who* → untuk orang (dan setelah preposition jadi *whom*).
      - *what* → bukan relative pronoun untuk noun.

      - **Arti:** Alat yang digunakan manusia purba untuk memotong batu ditemukan di dekat sungai.
      - **Kosakata:** *tool* = alat · *ancient* = purba, kuno · *cut* = memotong · *stone* = batu
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: b11
    tier: B
    type: choice
    objective: prep-rel
    prompt: The period ____ the temple was built is known as the golden age of the kingdom.
    choices: ['when', 'where', 'which', 'who']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The period} [{C: when} {S: the temple} {V: was built}] {V: is known} {K: as the golden age of the kingdom}.

      Noun-nya **waktu** (*the period*), dan clause *the temple was built* sudah lengkap → *when*.

      - *which* → clause sudah lengkap. Bisa benar kalau ditulis *during which*.
      - *where* → tempat. *who* → orang.

      - **Arti:** Masa ketika candi itu dibangun dikenal sebagai zaman keemasan kerajaan tersebut.
      - **Kosakata:** *period* = masa, periode · *temple* = candi · *golden age* = zaman keemasan · *kingdom* = kerajaan
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: b12
    tier: B
    type: choice
    objective: whose
    prompt: The woman ____ car was parked outside received a ticket.
    choices: ['who', 'which', 'whose', 'whom']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The woman} [{C: whose} {S: car} {V: was parked} {K: outside}] {V: received} {O: a ticket}.

      Mobil **milik** perempuan itu → *whose car*.

      - **Arti:** Perempuan yang mobilnya diparkir di luar menerima surat tilang.
      - **Kosakata:** *park* = memarkir · *outside* = di luar · *ticket* = surat tilang
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: b13
    tier: B
    type: choice
    objective: reduced
    prompt: Any student ____ to join the trip must pay before Friday.
    choices: ['wishing', 'wishes', 'wished', 'who wishing']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Any student} {K: wishing to join the trip} {V: must pay} {K: before Friday}.

      Bentuk pendek dari *who wishes*. Siswa itu yang **ingin** (aktif) → *wishing*.

      - *wishes* → verb kedua tanpa connector.
      - *wished* → V3 pasif, tidak logis.
      - *who wishing* → connector dengan V-ing saja, tidak ada verb lengkap.

      - **Arti:** Setiap siswa yang ingin ikut perjalanan harus membayar sebelum hari Jumat.
      - **Kosakata:** *wish to* = ingin · *join* = ikut · *trip* = perjalanan · *pay* = membayar
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: b14
    tier: B
    type: choice
    objective: reduced
    prompt: The novel, ____ was first published in 1980, is still widely read today.
    choices: ['that', 'which', 'it', 'what']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The novel}, [{C: which} {V: was first published} {K: in 1980}], {V: is} {K: still widely} {O: read} {K: today}.

      Informasi tambahan di antara koma tentang benda → *which*.

      - *that* → tidak boleh setelah koma.
      - *it* → tanpa connector.
      - *what* → bukan relative pronoun.

      - **Arti:** Novel itu, yang pertama kali diterbitkan pada tahun 1980, masih banyak dibaca sampai sekarang.
      - **Kosakata:** *publish* = menerbitkan · *widely* = secara luas · *read* (V3 *read*) = membaca
    source: https://owl.purdue.edu/owl/general_writing/grammar/that_vs_which.html
  - id: b15
    tier: B
    type: choice
    objective: prep-rel
    prompt: The people ____ I work are very friendly.
    choices: ['with whom', 'whom', 'with who', 'which']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The people} [{K: with whom} {S: I} {V: work}] {V: are} {O: very friendly}.

      *work with someone* = bekerja **dengan** seseorang. Preposition *with* pindah ke depan → *with whom*.

      - *whom* saja → *with*-nya hilang.
      - *with who* → setelah preposition harus *whom*.
      - *which* → untuk benda.

      - **Arti:** Orang-orang yang bekerja denganku sangat ramah.
      - **Kosakata:** *work with* = bekerja dengan · *friendly* = ramah
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: b16
    tier: B
    type: choice
    style: error
    objective: no-repeat
    prompt: 'The [[book]] [[which]] I bought [[it]] yesterday [[is]] very interesting.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The book} [{C: which} {S: I} {V: bought} {X: it} {K: yesterday}] {V: is} {O: very interesting}.

      *which* sudah menjadi object dari *bought*. *it* adalah object ganda.

      - **Perbaikan:** {S: The book} [{C: which} {S: I} {V: bought} {K: yesterday}] {V: is} {O: very interesting}.
      - **Arti:** Buku yang aku beli kemarin sangat menarik.
      - **Kosakata:** *buy* (V2 *bought*) = membeli · *interesting* = menarik
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: b17
    tier: B
    type: choice
    style: error
    objective: rel-pronoun
    prompt: 'The [[engineer]] [[which]] designed the bridge [[won]] an [[award]].'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The engineer} [{X: which} {V: designed} {O: the bridge}] {V: won} {O: an award}.

      *engineer* adalah **orang** → *who*, bukan *which*.

      - **Perbaikan:** {S: The engineer} [{C: who} {V: designed} {O: the bridge}] {V: won} {O: an award}.
      - **Arti:** Insinyur yang merancang jembatan itu memenangkan sebuah penghargaan.
      - **Kosakata:** *engineer* = insinyur · *design* = merancang · *award* = penghargaan
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: b18
    tier: B
    type: choice
    style: error
    objective: whose
    prompt: 'The house [[who]] [[roof]] was damaged [[has]] [[been]] repaired.'
    answer: A
    explanation: |
      **Bedah kalimat:** {S: The house} [{X: who} roof {V: was damaged}] {V: has been repaired}.

      Atap **milik** rumah → *whose roof*. *who* tidak bisa diikuti noun, dan juga hanya untuk orang.

      - **Perbaikan:** {S: The house} [{C: whose} {S: roof} {V: was damaged}] {V: has been repaired}.
      - **Arti:** Rumah yang atapnya rusak sudah diperbaiki.
      - **Kosakata:** *roof* = atap · *damage* = merusak · *repair* = memperbaiki
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: b19
    tier: B
    type: choice
    style: error
    objective: reduced
    prompt: 'Lombok, [[that]] [[is]] [[east]] of Bali, [[has]] beautiful beaches.'
    answer: A
    explanation: |
      **Bedah kalimat:** {S: Lombok}, [{X: that} {V: is} {K: east of Bali}], {V: has} {O: beautiful beaches}.

      Clause di antara koma (non-restrictive) tidak boleh memakai *that*. Pakai *which*.

      - **Perbaikan:** {S: Lombok}, [{C: which} {V: is} {K: east of Bali}], {V: has} {O: beautiful beaches}.
      - **Arti:** Lombok, yang terletak di sebelah timur Bali, memiliki pantai-pantai yang indah.
      - **Kosakata:** *east of* = di sebelah timur · *beautiful* = indah · *beach* = pantai
    source: https://owl.purdue.edu/owl/general_writing/grammar/that_vs_which.html
  - id: b20
    tier: B
    type: choice
    style: error
    objective: prep-rel
    prompt: 'The [[hotel]] [[which]] we stayed [[was]] near the [[beach]].'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The hotel} [{X: which} {S: we} {V: stayed}] {V: was} {K: near the beach}.

      *stay* tidak punya object (kita menginap **di** hotel). Jadi pakai *where* atau *at which*.

      - **Perbaikan:** {S: The hotel} [{C: where} {S: we} {V: stayed}] {V: was} {K: near the beach}.
      - **Arti:** Hotel tempat kami menginap berada di dekat pantai.
      - **Kosakata:** *stay* = menginap · *near* = dekat
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: b21
    tier: B
    type: choice
    style: error
    objective: prep-rel
    prompt: 'The man to [[who]] I [[gave]] the [[money]] [[was]] honest.'
    answer: A
    explanation: |
      **Bedah kalimat:** {S: The man} [{K: to {X: who}} {S: I} {V: gave} {O: the money}] {V: was} {O: honest}.

      Setelah preposition (*to*) untuk orang → *whom*.

      - **Perbaikan:** {S: The man} [{K: to whom} {S: I} {V: gave} {O: the money}] {V: was} {O: honest}.
      - **Arti:** Pria yang aku beri uang itu jujur.
      - **Kosakata:** *give* (V2 *gave*) = memberi · *honest* = jujur
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: b22
    tier: B
    type: choice
    style: error
    objective: no-repeat
    prompt: 'The [[students]] [[who]] passed the exam [[they]] [[received]] certificates.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The students} [{C: who} {V: passed} {O: the exam}] {X: they} {V: received} {O: certificates}.

      Subject utama adalah *The students*. *they* mengulang subject yang sama.

      - **Perbaikan:** {S: The students} [{C: who} {V: passed} {O: the exam}] {V: received} {O: certificates}.
      - **Arti:** Para siswa yang lulus ujian menerima sertifikat.
      - **Kosakata:** *pass* = lulus · *receive* = menerima · *certificate* = sertifikat
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: b23
    tier: B
    type: choice
    style: error
    objective: prep-rel
    prompt: 'The [[city]] [[in which]] she lives [[in]] is [[very]] crowded.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The city} [{K: in which} {S: she} {V: lives} {X: in}] {V: is} {O: very crowded}.

      Preposition *in* sudah dipindah ke depan (*in which*). *in* di akhir menjadi dobel.

      - **Perbaikan:** {S: The city} [{K: in which} {S: she} {V: lives}] {V: is} {O: very crowded}.
      - **Arti:** Kota tempat dia tinggal sangat padat.
      - **Kosakata:** *live in* = tinggal di · *crowded* = padat
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: b24
    tier: B
    type: choice
    style: error
    objective: whose
    prompt: 'The [[company]] [[whose]] [[its]] products are popular is [[growing]] fast.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The company} [{C: whose} {X: its} products {V: are} {O: popular}] {V: is growing} {K: fast}.

      *whose* sudah berarti "yang ...-nya". *its* mengulang kepemilikan yang sama.

      - **Perbaikan:** {S: The company} [{C: whose} {S: products} {V: are} {O: popular}] {V: is growing} {K: fast}.
      - **Arti:** Perusahaan yang produknya populer itu berkembang pesat.
      - **Kosakata:** *product* = produk · *popular* = populer · *grow* = berkembang · *fast* = cepat
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: b25
    tier: B
    type: choice
    style: error
    objective: reduced
    prompt: 'She [[was]] the first person [[finished]] the [[test]] [[today]].'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: She} {V: was} {O: the first person} {X: finished} {O: the test} {K: today}.

      *finished* menjadi verb kedua tanpa connector. Setelah *the first person*, bentuk pendeknya **to + V1**: *to finish*.

      - **Perbaikan:** {S: She} {V: was} {O: the first person} {K: to finish the test today}.
      - **Arti:** Dia adalah orang pertama yang menyelesaikan tes hari ini.
      - **Kosakata:** *the first person* = orang pertama · *finish* = menyelesaikan · *test* = tes
    source: https://en.wikipedia.org/wiki/English_relative_clauses

  # ---------------------------------------------------------------- Tier C: kalimat panjang & jebakan
  - id: c01
    tier: C
    type: choice
    objective: whose
    prompt: Alfred Russel Wallace, ____ observations in the Malay Archipelago shaped the theory of evolution, traveled there for eight years.
    choices: ['whose', 'who', 'which', 'that his']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Alfred Russel Wallace}, [{C: whose} {S: observations} {K: in the Malay Archipelago} {V: shaped} {O: the theory of evolution}], {V: traveled} {K: there for eight years}.

      Pengamatan **milik** Wallace → *whose observations*.

      - *who* / *which* → tidak bisa langsung diikuti noun milik.
      - *that his* → *that* tidak boleh setelah koma, dan *his* tidak perlu.

      - **Arti:** Alfred Russel Wallace, yang pengamatannya di Kepulauan Melayu turut membentuk teori evolusi, menjelajahi wilayah itu selama delapan tahun.
      - **Kosakata:** *observation* = pengamatan · *archipelago* = kepulauan · *shape* = membentuk · *theory of evolution* = teori evolusi
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: c02
    tier: C
    type: choice
    style: error
    objective: no-repeat
    prompt: 'The [[ancient]] manuscripts, [[most]] of [[them]] were written on palm leaves, [[are]] kept in the national library.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The ancient manuscripts}, [most of {X: them} {V: were written} {K: on palm leaves}], {V: are kept} {K: in the national library}.

      Ada 3 verb-like (*were written*, *are kept*), jadi perlu connector untuk clause di tengah. *most of them* tidak membawa connector. Ganti dengan *most of which*.

      - **Perbaikan:** {S: The ancient manuscripts}, [{C: most of which} {V: were written} {K: on palm leaves}], {V: are kept} …
      - **Arti:** Naskah-naskah kuno itu, yang sebagian besar ditulis di atas daun lontar, disimpan di perpustakaan nasional.
      - **Kosakata:** *manuscript* = naskah · *palm leaf* = daun lontar · *keep* (V3 *kept*) = menyimpan · *national library* = perpustakaan nasional
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: c03
    tier: C
    type: choice
    objective: whose
    prompt: Sulawesi, ____ shape resembles the letter K, is home to many animals found nowhere else.
    choices: ['whose', 'which', 'that its', 'its']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Sulawesi}, [{C: whose} {S: shape} {V: resembles} {O: the letter K}], {V: is} {O: home} {K: to many animals found nowhere else}.

      Bentuk **milik** pulau Sulawesi → *whose shape*. *whose* boleh untuk benda dan tempat.

      - *which shape* → *which* + noun berarti "yang mana", bukan kepemilikan.
      - *that its* → *that* tidak boleh setelah koma.
      - *its* → tanpa connector.

      - **Arti:** Sulawesi, yang bentuknya menyerupai huruf K, adalah rumah bagi banyak hewan yang tidak ditemukan di tempat lain.
      - **Kosakata:** *shape* = bentuk · *resemble* = menyerupai · *letter* = huruf · *nowhere else* = tidak di tempat lain
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: c04
    tier: C
    type: choice
    style: error
    objective: prep-rel
    prompt: 'Coral reefs [[are]] ecosystems [[which]] thousands of species [[depend]] [[for]] survival.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: Coral reefs} {V: are} {O: ecosystems} [{X: which} {S: thousands of species} {V: depend} {K: for survival}].

      *depend* selalu memakai *on* (bergantung **pada**). Karena *on* tidak ada di akhir clause, ia harus di depan: *on which*.

      - **Perbaikan:** … {O: ecosystems} [{K: on which} {S: thousands of species} {V: depend} {K: for survival}].
      - **Arti:** Terumbu karang adalah ekosistem tempat ribuan spesies bergantung untuk bertahan hidup.
      - **Kosakata:** *coral reef* = terumbu karang · *ecosystem* = ekosistem · *depend on* = bergantung pada · *survival* = kelangsungan hidup
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: c05
    tier: C
    type: choice
    objective: reduced
    prompt: The museum displays stone tools ____ by early humans more than a million years ago.
    choices: ['used', 'using', 'which used', 'were used']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The museum} {V: displays} {O: stone tools} {K: used by early humans more than a million years ago}.

      Bentuk pendek dari *which were used*. Alat itu **digunakan** (pasif, ada *by*) → V3 *used*.

      - *using* / *which used* → aktif (alat yang menggunakan).
      - *were used* → verb kedua tanpa connector.

      - **Arti:** Museum itu memamerkan perkakas batu yang digunakan manusia purba lebih dari satu juta tahun yang lalu.
      - **Kosakata:** *display* = memamerkan · *stone tool* = perkakas batu · *early humans* = manusia purba
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: c06
    tier: C
    type: choice
    objective: prep-rel
    prompt: Researchers interviewed local farmers, many of ____ had lost their crops to the drought.
    choices: ['them', 'who', 'which', 'whom']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: Researchers} {V: interviewed} {O: local farmers}, [{C: many of whom} {V: had lost} {O: their crops} {K: to the drought}].

      2 verb (*interviewed*, *had lost*) → butuh connector. Pola *many of / some of / most of + whom* (orang) atau *which* (benda).

      - *them* → tanpa connector.
      - *who* → setelah *of* (preposition) harus *whom*.
      - *which* → untuk benda.

      - **Arti:** Para peneliti mewawancarai petani lokal, banyak di antaranya kehilangan hasil panen akibat kekeringan.
      - **Kosakata:** *interview* = mewawancarai · *local* = lokal · *crop* = hasil panen · *drought* = kekeringan
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: c07
    tier: C
    type: choice
    style: error
    objective: no-repeat
    prompt: 'The [[conference]], [[which]] [[it]] was held in Malang, [[attracted]] hundreds of researchers.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The conference}, [{C: which} {X: it} {V: was held} {K: in Malang}], {V: attracted} {O: hundreds of researchers}.

      *which* sudah menjadi subject di dalam clause. *it* adalah subject ganda.

      - **Perbaikan:** {S: The conference}, [{C: which} {V: was held} {K: in Malang}], {V: attracted} …
      - **Arti:** Konferensi itu, yang diadakan di Malang, menarik ratusan peneliti.
      - **Kosakata:** *conference* = konferensi · *hold* (V3 *held*) = mengadakan · *attract* = menarik · *hundreds of* = ratusan
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: c08
    tier: C
    type: choice
    objective: reduced
    prompt: Yuri Gagarin was the first human ____ into outer space.
    choices: ['traveled', 'he traveled', 'to travel', 'traveling']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: Yuri Gagarin} {V: was} {O: the first human} {K: to travel into outer space}.

      *the first + noun* → **to + V1**.

      - *traveled* / *he traveled* → verb kedua tanpa connector.
      - *traveling* → setelah *the first* yang baku adalah *to travel*.

      - **Arti:** Yuri Gagarin adalah manusia pertama yang melakukan perjalanan ke luar angkasa.
      - **Kosakata:** *human* = manusia · *travel* = bepergian · *outer space* = luar angkasa
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: c09
    tier: C
    type: choice
    style: error
    objective: prep-rel
    prompt: 'The [[period]] [[which]] the dinosaurs lived [[is]] called [[the]] Mesozoic Era.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The period} [{X: which} {S: the dinosaurs} {V: lived}] {V: is called} {O: the Mesozoic Era}.

      *lived* tidak punya object, jadi clause-nya sudah lengkap. Untuk waktu → *when* atau *during which*.

      - **Perbaikan:** {S: The period} [{C: when} {S: the dinosaurs} {V: lived}] {V: is called} {O: the Mesozoic Era}.
      - **Arti:** Periode ketika dinosaurus hidup disebut Era Mesozoikum.
      - **Kosakata:** *period* = periode, masa · *live* = hidup · *be called* = disebut · *era* = era, zaman
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: c10
    tier: C
    type: choice
    objective: rel-pronoun
    prompt: The Toba eruption, ____ about 74,000 years ago, was one of the largest volcanic eruptions in Earth's history.
    choices: ['occurred', 'which occurred', 'it occurred', 'was occurring']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The Toba eruption}, [{C: which} {V: occurred} {K: about 74,000 years ago}], {V: was} {O: one of the largest volcanic eruptions} {K: in Earth's history}.

      Verb utama *was* sudah ada. *occur* tidak punya bentuk pasif, jadi tidak bisa dipendekkan menjadi V3 seperti *built*. Pakai clause lengkap: *which occurred*.

      - *occurred* → di sini terbaca sebagai V2, jadi verb kedua tanpa connector.
      - *it occurred* / *was occurring* → verb kedua tanpa connector.

      - **Arti:** Letusan Toba, yang terjadi sekitar 74.000 tahun yang lalu, adalah salah satu letusan gunung api terbesar dalam sejarah Bumi.
      - **Kosakata:** *eruption* = letusan · *occur* = terjadi · *volcanic* = gunung api · *history* = sejarah
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: c11
    tier: C
    type: choice
    style: error
    objective: no-repeat
    prompt: 'The [[region]] [[where]] the coffee [[is]] grown [[there]] has rich volcanic soil.'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The region} [{C: where} {S: the coffee} {V: is grown} {X: there}] {V: has} {O: rich volcanic soil}.

      *where* sudah berarti "di tempat itu". *there* mengulang keterangan tempat yang sama.

      - **Perbaikan:** {S: The region} [{C: where} {S: the coffee} {V: is grown}] {V: has} {O: rich volcanic soil}.
      - **Arti:** Daerah tempat kopi itu ditanam memiliki tanah vulkanik yang subur.
      - **Kosakata:** *region* = daerah · *grow* (V3 *grown*) = menanam · *rich soil* = tanah subur
    source: https://en.wikipedia.org/wiki/English_relative_clauses
  - id: c12
    tier: C
    type: choice
    objective: prep-rel
    prompt: The old documents, ____ were damaged in the fire, could not be recovered.
    choices: ['which most of', 'that most', 'most of them', 'most of which']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The old documents}, [{C: most of which} {V: were damaged} {K: in the fire}], {V: could not be recovered}.

      Pola **most of which** (sebagian besar di antaranya) membawa connector. Verb utamanya *could not be recovered*.

      - *which most of* → urutan salah.
      - *that most* → *that* tidak boleh setelah koma.
      - *most of them* → tanpa connector.

      - **Arti:** Dokumen-dokumen lama itu, yang sebagian besar rusak dalam kebakaran, tidak dapat dipulihkan.
      - **Kosakata:** *document* = dokumen · *damage* = merusak · *fire* = kebakaran · *recover* = memulihkan
    source: https://en.wikipedia.org/wiki/English_relative_clauses

---

# Adjective Clause & Bentuk Pendeknya

**Adjective clause** adalah clause yang **menjelaskan noun** di depannya, seperti "yang ..." dalam
bahasa Indonesia. Connector-nya (*who, which, that...*) sering sekaligus menjadi subject atau object
di dalam clause itu. Di situlah jebakan BEPT biasanya dipasang.

| Label | Di modul ini dipakai untuk |
|---|---|
| {S: S} | Subject |
| {V: V} | Verb |
| {O: O} | Object / pelengkap |
| {C: C} | Relative pronoun: *who, which, that, whom, whose, where, when, why* |
| {K: K} | Keterangan (termasuk *in which*, *to whom*) |
| {X: X} | Bagian yang salah |

Adjective clause ditandai kurung siku: {S: The man} [{C: who} {V: lives} {K: here}] {V: is} {O: a doctor}.

## Di BEPT muncul seperti ini

**Structure:**

> The scientist ____ research led to the new vaccine received many awards.
>
> (A) who · (B) which · (C) whom · (D) whose

{S: The scientist} [{C: whose} {S: research} {V: led} {K: to the new vaccine}] {V: received} {O: many awards}.

Setelah celah langsung ada noun (*research*) milik ilmuwan itu → **(D) whose**.

*Arti: Ilmuwan yang penelitiannya menghasilkan vaksin baru itu menerima banyak penghargaan.*

**Written Expression:**

> The *book* (A) *which* (B) I bought *it* (C) yesterday *is* (D) very interesting.

{S: The book} [{C: which} {S: I} {V: bought} {X: it} {K: yesterday}] {V: is} {O: very interesting}.

*which* sudah menjadi object dari *bought*, jadi *it* berlebih → **(C)**.

*Arti: Buku yang aku beli kemarin sangat menarik.*

## Memilih relative pronoun

| Pronoun | Untuk | Posisi di dalam clause | Contoh |
|---|---|---|---|
| **who** | orang | subject | the woman **who** lives next door |
| **whom** | orang | object / setelah preposition | the man **whom** we met · the man **to whom** I spoke |
| **which** | benda / hewan | subject atau object | the book **which** I borrowed |
| **that** | orang / benda | subject atau object (tanpa koma) | the book **that** I borrowed |
| **whose** | kepemilikan (+ noun) | di depan noun milik | the student **whose** phone was stolen |
| **where** | tempat | clause sudah lengkap | the house **where** I was born |
| **when** | waktu | clause sudah lengkap | the day **when** we met |
| **why** | alasan | clause sudah lengkap | the reason **why** he left |

*Arti: perempuan yang tinggal di sebelah · pria yang kami temui / yang aku ajak bicara · buku yang aku
pinjam · siswa yang ponselnya dicuri · rumah tempat aku lahir · hari ketika kami bertemu · alasan
mengapa dia pergi.*

```mermaid
flowchart TD
  A["Celah setelah noun"] --> B{"Langsung diikuti noun milik?"}
  B -->|ya| C["whose"]
  B -->|tidak| D{"Clause setelahnya sudah lengkap?"}
  D -->|ya| E["where / when / why atau prep + which"]
  D -->|kurang subject| F["who (orang) / which (benda) / that"]
  D -->|kurang object| G["whom (orang) / which (benda) / that"]
```

## Aturan 1: jangan mengulang

Relative pronoun **menggantikan** noun di dalam clause. Jangan tulis noun/pronoun itu lagi:

| ❌ Salah | ✅ Benar | Yang berlebih |
|---|---|---|
| the book which I bought {X: it} | the book which I bought | object ganda |
| The students who passed {X: they} received ... | The students who passed received ... | subject ganda |
| the company whose {X: its} products ... | the company whose products ... | kepemilikan ganda |
| the region where coffee is grown {X: there} | the region where coffee is grown | keterangan ganda |
| the city in which she lives {X: in} | the city in which she lives | preposition ganda |

## Aturan 2: preposition + which / whom

Kalau verb di dalam clause butuh preposition (*depend **on**, work **with**, speak **to***),
preposition itu boleh di akhir clause atau di depan relative pronoun:

```text
the people  whom I work with        ✅ (informal)
the people  with whom I work        ✅ (formal: gaya TOEFL)
the people  with who I work         ❌  (setelah preposition: whom)
the people  with that I work        ❌  (that tidak boleh setelah preposition)
```

Pola kuantitas juga memakai *whom/which*:

{S: Researchers} {V: interviewed} {O: farmers}, [{C: many of whom} {V: had lost} {O: their crops}].

*Arti: Para peneliti mewawancarai petani, banyak di antaranya kehilangan hasil panen.*

## Aturan 3: koma dan *that*

| Jenis | Koma | Boleh *that*? | Contoh |
|---|---|---|---|
| **Restrictive** (menentukan yang mana) | tidak | ✅ | The book **that/which** I bought is red. |
| **Non-restrictive** (info tambahan) | **ya** | ❌ | Bali, **which** is famous for its beaches, ... |

> [!WARNING]
> Begitu ada **koma sebelum celah**, coret pilihan *that*. Untuk orang pakai *who*, untuk benda pakai
> *which*.

## Bentuk pendek (reduced adjective clause)

| Lengkap | Pendek | Kapan |
|---|---|---|
| the man **who is sitting** there | the man **sitting** there | aktif → V-ing |
| the bridge **which was built** in 2009 | the bridge **built** in 2009 | pasif → V3 |
| anyone **who wishes** to join | anyone **wishing** to join | aktif tanpa *be* → V-ing |
| the first woman **who won** the prize | the first woman **to win** the prize | setelah *the first / last / only* → to V1 |
| Paris, **which is** the capital of France | Paris, **the capital of France** | *which/who + be + noun* → appositive |

*Arti: pria yang duduk di sana · jembatan yang dibangun tahun 2009 · siapa pun yang ingin ikut ·
perempuan pertama yang memenangkan hadiah itu · Paris, ibu kota Prancis.*

Detail V-ing atau V3 dibahas di modul #3 (Participle).

## Ringkasan satu layar

| Cek | Aturan |
|---|---|
| Orang / benda | who, whom → orang · which → benda · that → keduanya (tanpa koma) |
| Subject / object | kurang subject → who/which · kurang object → whom/which |
| Kepemilikan | whose + noun (orang **dan** benda) |
| Clause lengkap | where (tempat), when (waktu), why (alasan), prep + which |
| Jangan ulang | which ... ~~it~~ · who ... ~~they~~ · whose ~~its~~ |
| Koma | setelah koma: who / which, **bukan that** |
| Preposition | prep + whom / which (bukan who / that) |
| Pendek | V-ing (aktif) · V3 (pasif) · the first/only + to V1 |
