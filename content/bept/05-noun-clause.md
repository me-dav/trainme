---
format: 1
id: bept-noun-clause
course:
  slug: bept
  title: BEPT
  description: Persiapan Brawijaya English Proficiency Test (format TOEFL ITP) — Structure & Written Expression, Reading, Listening.
title: Noun Clause
summary: Clause yang berfungsi sebagai noun, menjadi subject, object, atau object of preposition. Urutan kata pernyataan, that vs what, whether vs if, dan pola recommend that he take.
order: 5
version: 1
status: draft
updated: '2026-12-08'
quiz:
  A: 15
  B: 10
  C: 7
objectives:
  - id: nc-subject
    text: Noun clause sebagai subject, termasuk verb utamanya yang tunggal
  - id: word-order
    text: 'Urutan kata di dalam noun clause adalah S + V (pernyataan), bukan urutan pertanyaan'
  - id: that-what
    text: 'Memilih that (clause sudah lengkap) atau what (clause kehilangan subject/object)'
  - id: whether-if
    text: 'Whether vs if: if tidak bisa di awal kalimat, setelah preposition, atau langsung sebelum or not'
  - id: subjunctive
    text: 'Pola recommend / suggest / insist / it is important + that + S + V1 (tanpa -s)'
sources:
  - title: ETS — TOEFL ITP Test Content (Structure and Written Expression)
    url: https://www.ets.org/toefl/itp/test-content.html
  - title: Purdue OWL — Identifying Independent and Dependent Clauses
    url: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - title: Purdue OWL — Verbs, Voice and Mood
    url: https://owl.purdue.edu/owl/general_writing/academic_writing/active_and_passive_voice/verbs_voice_and_mood.html
  - title: Wikipedia — Content clause
    url: https://en.wikipedia.org/wiki/Content_clause
  - title: Wikipedia — English subjunctive
    url: https://en.wikipedia.org/wiki/English_subjunctive
questions:
  # ---------------------------------------------------------------- Tier A: mengenali pola
  - id: a01
    tier: A
    type: choice
    objective: word-order
    prompt: I don't know where ____.
    choices: ['he lives', 'does he live']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: I} {V: don't know} {O: {C: where} {S: he} {V: lives}}.

      *where he lives* adalah **noun clause** yang menjadi object dari *know*. Di dalam noun clause, urutannya **pernyataan**: S + V. Bukan urutan pertanyaan (*does he live*).

      - **Arti:** Aku tidak tahu di mana dia tinggal.
      - **Kosakata:** *know* = tahu · *where* = di mana · *live* = tinggal
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: a02
    tier: A
    type: choice
    objective: word-order
    prompt: Can you tell me what time ____?
    choices: ['does the store open', 'the store opens']
    answer: B
    explanation: |
      **Kalimat lengkap:** {V: Can} {S: you} {V: tell} {O: me} {O: {C: what time} {S: the store} {V: opens}}?

      Pertanyaannya ada di bagian depan (*Can you tell me*). Bagian *what time ...* adalah noun clause, jadi urutannya S + V: *the store opens*.

      - **Arti:** Bisakah kamu memberi tahu aku jam berapa toko itu buka?
      - **Kosakata:** *tell* = memberi tahu · *what time* = jam berapa · *store* = toko · *open* = buka
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: a03
    tier: A
    type: choice
    objective: nc-subject
    prompt: ____ he said surprised everyone.
    choices: ['What', 'Because']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: {C: What} he said} {V: surprised} {O: everyone}.

      Ada dua verb (*said*, *surprised*), jadi butuh 1 connector. Verb *surprised* juga butuh subject. *What he said* (apa yang dia katakan) menjadi **subject** sekaligus membawa connector.

      - *Because he said* → hanya keterangan sebab. Verb *surprised* tidak punya subject.

      - **Arti:** Apa yang dia katakan mengejutkan semua orang.
      - **Kosakata:** *what* = apa yang · *say* (V2 *said*) = berkata · *surprise* = mengejutkan
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: a04
    tier: A
    type: choice
    objective: nc-subject
    prompt: What they need ____ more time.
    choices: ['is', 'are']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: {C: What} they need} {V: is} {O: more time}.

      Noun clause sebagai subject dihitung **tunggal** (satu hal), jadi verb-nya *is*. Jangan terkecoh oleh *they*: itu subject di dalam clause, bukan subject kalimat.

      - **Arti:** Yang mereka butuhkan adalah lebih banyak waktu.
      - **Kosakata:** *need* = butuh · *more time* = lebih banyak waktu
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: a05
    tier: A
    type: choice
    objective: that-what
    prompt: I believe ____ honesty is the best policy.
    choices: ['that', 'what']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: I} {V: believe} {O: {C: that} {S: honesty} {V: is} {O: the best policy}}.

      Clause setelah isian sudah **lengkap** (ada subject *honesty*, verb *is*, dan pelengkap). Clause lengkap memakai *that* (bahwa).

      - *what* → dipakai kalau clause-nya **kehilangan** subject atau object (*what he said*: *said* tidak punya object).

      - **Arti:** Aku percaya bahwa kejujuran adalah kebijakan terbaik.
      - **Kosakata:** *believe* = percaya · *honesty* = kejujuran · *policy* = kebijakan
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: a06
    tier: A
    type: choice
    objective: that-what
    prompt: She showed me ____ she had bought.
    choices: ['that', 'what']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: She} {V: showed} {O: me} {O: {C: what} {S: she} {V: had bought}}.

      *had bought* (telah membeli) butuh object: membeli **apa**? Object-nya tidak ada di clause, jadi isian harus *what* (apa yang). *what* sekaligus menjadi object dari *bought*.

      - *that* → hanya untuk clause yang sudah lengkap.

      - **Arti:** Dia menunjukkan kepadaku apa yang telah dia beli.
      - **Kosakata:** *show* (V2 *showed*) = menunjukkan · *buy* (V3 *bought*) = membeli
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: a07
    tier: A
    type: choice
    objective: whether-if
    prompt: ____ he will come is still uncertain.
    choices: ['Whether', 'If']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: {C: Whether} he will come} {V: is} {K: still} {O: uncertain}.

      Noun clause di **awal kalimat** (sebagai subject) harus memakai *Whether*. *If* tidak bisa membuka kalimat dengan fungsi seperti ini.

      - **Arti:** Apakah dia akan datang masih belum pasti.
      - **Kosakata:** *whether* = apakah · *still* = masih · *uncertain* = belum pasti
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: a08
    tier: A
    type: choice
    objective: whether-if
    prompt: Kalimat mana yang **benar**?
    choices: ['I wonder if or not she will come.', 'I wonder whether or not she will come.', 'I wonder whether or not will she come.', 'I wonder or not whether she will come.']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: I} {V: wonder} {O: {C: whether or not} {S: she} {V: will come}}.

      *or not* boleh langsung setelah **whether**, tapi **tidak** setelah *if*. Urutan di dalam clause tetap pernyataan (*she will come*).

      - (A) *if or not* → salah.
      - (C) *will she come* → urutan pertanyaan.
      - (D) *or not* tidak boleh di depan *whether*.

      - **Arti:** Aku bertanya-tanya apakah dia akan datang atau tidak.
      - **Kosakata:** *wonder* = bertanya-tanya · *whether or not* = apakah ... atau tidak
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: a09
    tier: A
    type: choice
    objective: subjunctive
    prompt: The doctor recommended that he ____ more water.
    choices: ['drinks', 'drink']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The doctor} {V: recommended} {O: {C: that} {S: he} {V: drink} {O: more water}}.

      Setelah *recommend / suggest / insist / demand + that*, verb di dalam clause memakai **V1 tanpa -s** untuk semua subject (disebut *subjunctive*). Jadi *he drink*, bukan *he drinks*.

      - **Arti:** Dokter menyarankan agar dia minum lebih banyak air.
      - **Kosakata:** *recommend* = menyarankan · *drink* = minum
    source: https://en.wikipedia.org/wiki/English_subjunctive
  - id: a10
    tier: A
    type: choice
    objective: nc-subject
    prompt: 'Dalam kalimat *I agree with what you said*, bagian *what you said* berfungsi sebagai ...'
    choices: ['subject', 'verb utama', 'object of preposition', 'keterangan waktu']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: I} {V: agree} {K: with {O: {C: what} you said}}.

      *with* adalah preposition, dan object-nya adalah seluruh noun clause *what you said*. Noun clause bisa mengisi semua posisi noun: subject, object, atau object of preposition.

      - **Arti:** Aku setuju dengan apa yang kamu katakan.
      - **Kosakata:** *agree with* = setuju dengan · *say* (V2 *said*) = berkata
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: a11
    tier: A
    type: choice
    objective: word-order
    prompt: Kalimat mana yang **benar**?
    choices: ['Do you know where is the bank?', 'Do you know where does the bank is?', 'Do you know the bank where is?', 'Do you know where the bank is?']
    answer: D
    explanation: |
      **Kalimat lengkap:** {V: Do} {S: you} {V: know} {O: {C: where} {S: the bank} {V: is}}?

      Pertanyaan sudah dibuat oleh *Do you know*. Bagian *where ...* adalah noun clause, jadi urutannya S + V: *the bank is*.

      - (A) *where is the bank* → urutan pertanyaan di dalam noun clause.
      - (B) dan (C) → susunannya rusak.

      - **Arti:** Apakah kamu tahu di mana banknya?
      - **Kosakata:** *bank* = bank · *where* = di mana
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: a12
    tier: A
    type: choice
    objective: nc-subject
    prompt: 'Diagnosis kalimat ini: *That the earth is round is a well-known fact.*'
    choices: ['Kurang subject', 'Kurang verb', 'Subject ganda', 'Sudah benar']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: {C: That} the earth is round} {V: is} {O: a well-known fact}.

      Ada 2 verb (*is* dan *is*) dan 1 connector (*That*). Seluruh clause *That the earth is round* menjadi subject, dan verb utamanya adalah *is* yang kedua. Lengkap.

      - **Arti:** Bahwa bumi itu bulat adalah fakta yang sudah diketahui umum.
      - **Kosakata:** *earth* = bumi · *round* = bulat · *well-known* = terkenal, diketahui umum · *fact* = fakta
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: a13
    tier: A
    type: choice
    objective: nc-subject
    prompt: 'Diagnosis kalimat ini: *Why she left the party so early.*'
    choices: ['Kurang subject', 'Kurang verb', 'Subject ganda', 'Sudah benar']
    answer: B
    explanation: |
      **Bedah kalimat:** {S: {C: Why} she left the party so early}.

      Ini hanya noun clause: 1 verb (*left*) dan 1 connector (*Why*). Rumusnya verb = connector + 1, jadi masih **kurang 1 verb utama**. Noun clause ini bisa jadi subject, tapi kalimatnya belum selesai.

      - **Perbaikan:** {S: {C: Why} she left the party so early} {V: is} {O: a mystery}.
      - **Arti:** Mengapa dia meninggalkan pesta begitu awal masih menjadi misteri.
      - **Kosakata:** *leave* (V2 *left*) = meninggalkan · *party* = pesta · *early* = awal · *mystery* = misteri
    source: https://owl.purdue.edu/owl/general_writing/punctuation/independent_and_dependent_clauses/index.html
  - id: a14
    tier: A
    type: choice
    objective: that-what
    prompt: ____ surprised me was the price.
    choices: ['That', 'It', 'What', 'Which']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: {C: What} surprised me} {V: was} {O: the price}.

      Clause *____ surprised me* tidak punya subject untuk *surprised*. *What* mengisi posisi subject itu sekaligus menjadi connector.

      - *That* → hanya untuk clause yang sudah lengkap.
      - *It* → membuat dua verb tanpa connector.
      - *Which* → butuh noun di depannya (adjective clause).

      - **Arti:** Yang mengejutkanku adalah harganya.
      - **Kosakata:** *surprise* = mengejutkan · *price* = harga
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: a15
    tier: A
    type: choice
    objective: subjunctive
    prompt: The manager insisted that every employee ____ on time.
    choices: ['is', 'was', 'be', 'being']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The manager} {V: insisted} {O: {C: that} {S: every employee} {V: be} {O: on time}}.

      Setelah *insist that*, verb di dalam clause memakai bentuk dasar. Bentuk dasar dari *is/am/are* adalah **be**.

      - *is* / *was* → bukan bentuk subjunctive.
      - *being* → bukan verb utama.

      - **Arti:** Manajer itu bersikeras agar setiap karyawan datang tepat waktu.
      - **Kosakata:** *insist* = bersikeras · *employee* = karyawan · *on time* = tepat waktu
    source: https://en.wikipedia.org/wiki/English_subjunctive
  - id: a16
    tier: A
    type: choice
    objective: whether-if
    prompt: Our plan depends on ____ it rains tomorrow.
    choices: ['if', 'that', 'what', 'whether']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: Our plan} {V: depends} {K: on {O: {C: whether} it rains tomorrow}}.

      Setelah **preposition** (*on*), noun clause "apakah" harus memakai *whether*, bukan *if*.

      - *that* → tidak bisa langsung setelah preposition.
      - *what* → clause *it rains tomorrow* sudah lengkap.

      - **Arti:** Rencana kami bergantung pada apakah besok hujan.
      - **Kosakata:** *plan* = rencana · *depend on* = bergantung pada · *rain* = hujan
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: a17
    tier: A
    type: choice
    objective: word-order
    prompt: I don't know what ____.
    choices: ['doing', 'do', 'to do', 'did I']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: I} {V: don't know} {O: {C: what} to do}.

      Noun clause dengan kata tanya boleh **dipendekkan** menjadi *wh- + to V1* kalau pelakunya sama dengan subject utama. *what to do* = *what I should do* (apa yang harus aku lakukan).

      - *doing* / *do* → tidak bisa langsung setelah *what* di posisi ini.
      - *did I* → urutan pertanyaan.

      - **Arti:** Aku tidak tahu harus berbuat apa.
      - **Kosakata:** *what to do* = apa yang harus dilakukan
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: a18
    tier: A
    type: choice
    objective: that-what
    prompt: It is clear ____ the plan will not work.
    choices: ['what', 'whether', 'which', 'that']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: It} {V: is} {O: clear} {O: {C: that} {S: the plan} {V: will not work}}.

      Pola *It is + adjective + that + clause lengkap*. *It* hanyalah subject "pengganti"; subject sebenarnya adalah clause *that the plan will not work*.

      - *what* → clause sudah lengkap.
      - *whether* → "apakah", tidak cocok dengan *clear* (jelas).
      - *which* → butuh noun di depannya.

      - **Arti:** Jelas bahwa rencana itu tidak akan berhasil.
      - **Kosakata:** *clear* = jelas · *plan* = rencana · *work* = berhasil, berjalan
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: a19
    tier: A
    type: choice
    objective: word-order
    prompt: Please tell me how much ____.
    choices: ['does this cost', 'costs this', 'this costs', 'is this cost']
    answer: C
    explanation: |
      **Kalimat lengkap:** {V: Please tell} {O: me} {O: {C: how much} {S: this} {V: costs}}.

      Noun clause → urutan pernyataan: S (*this*) + V (*costs*).

      - *does this cost* → urutan pertanyaan.
      - *costs this* / *is this cost* → susunan salah.

      - **Arti:** Tolong beri tahu aku berapa harga ini.
      - **Kosakata:** *how much* = berapa (harga/jumlah) · *cost* = berharga, memakan biaya
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: a20
    tier: A
    type: choice
    objective: nc-subject
    prompt: Whether the project will succeed ____ on the budget.
    choices: ['depend', 'depending', 'to depend', 'depends']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: {C: Whether} the project will succeed} {V: depends} {K: on the budget}.

      Subject-nya adalah noun clause *Whether the project will succeed*. Noun clause sebagai subject = **tunggal**, jadi *depends*.

      - *depend* → bentuk jamak.
      - *depending* / *to depend* → bukan verb utama.

      - **Arti:** Apakah proyek itu akan berhasil bergantung pada anggarannya.
      - **Kosakata:** *succeed* = berhasil · *depend on* = bergantung pada · *budget* = anggaran
    source: https://en.wikipedia.org/wiki/Content_clause

  # ---------------------------------------------------------------- Tier B: format BEPT
  - id: b01
    tier: B
    type: choice
    objective: nc-subject
    prompt: ____ dinosaurs became extinct is still debated by scientists.
    choices: ['How quickly', 'How quickly did', 'Because', 'That how quickly']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: {C: How quickly} dinosaurs became extinct} {V: is still debated} {K: by scientists}.

      Ada 2 verb (*became*, *is debated*), jadi butuh 1 connector, dan *is debated* butuh subject. *How quickly* membuka noun clause yang menjadi subject.

      - *How quickly did* → urutan pertanyaan di dalam noun clause (*did dinosaurs became* juga salah bentuk).
      - *Because* → *is debated* jadi tidak punya subject.
      - *That how quickly* → dua connector.

      - **Arti:** Seberapa cepat dinosaurus punah masih diperdebatkan oleh para ilmuwan.
      - **Kosakata:** *extinct* = punah · *debate* = memperdebatkan · *scientist* = ilmuwan
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: b02
    tier: B
    type: choice
    objective: that-what
    prompt: Scientists believe ____ the universe is about 13.8 billion years old.
    choices: ['what', 'that', 'which', 'about']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: Scientists} {V: believe} {O: {C: that} {S: the universe} {V: is} {O: about 13.8 billion years old}}.

      Clause setelah isian lengkap (S *the universe* + V *is*). Clause lengkap sebagai object memakai *that*.

      - *what* → clause-nya harus kehilangan subject/object.
      - *which* → butuh noun di depannya.
      - *about* → preposition, tidak bisa diikuti clause.

      - **Arti:** Para ilmuwan percaya bahwa alam semesta berusia sekitar 13,8 miliar tahun.
      - **Kosakata:** *believe* = percaya · *universe* = alam semesta · *billion* = miliar
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: b03
    tier: B
    type: choice
    objective: word-order
    prompt: No one knows for certain ____ Borobudur.
    choices: ['who did design', 'designed who', 'whom designed', 'who designed']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: No one} {V: knows} {K: for certain} {O: {C: who} designed Borobudur}.

      *who* di sini menjadi **subject** di dalam noun clause (siapa yang merancang), jadi langsung diikuti verb: *who designed*.

      - *who did design* → urutan pertanyaan (penekanan), tidak dipakai di noun clause.
      - *designed who* → susunan terbalik.
      - *whom designed* → *whom* adalah bentuk object, tidak bisa jadi subject.

      - **Arti:** Tidak ada yang tahu pasti siapa yang merancang Borobudur.
      - **Kosakata:** *for certain* = dengan pasti · *design* = merancang
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: b04
    tier: B
    type: choice
    objective: that-what
    prompt: ____ the city needs is a better public transportation system.
    choices: ['That', 'What', 'Which', 'It']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: {C: What} the city needs} {V: is} {O: a better public transportation system}.

      *needs* (membutuhkan) tidak punya object di dalam clause: kota butuh **apa**? *What* mengisi posisi object itu sekaligus menjadi connector.

      - *That* → clause *the city needs* belum lengkap.
      - *Which* → butuh noun di depannya.
      - *It* → dua verb tanpa connector.

      - **Arti:** Yang dibutuhkan kota itu adalah sistem transportasi umum yang lebih baik.
      - **Kosakata:** *need* = membutuhkan · *public transportation* = transportasi umum · *system* = sistem
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: b05
    tier: B
    type: choice
    objective: whether-if
    prompt: The committee is discussing ____ the festival should be postponed.
    choices: ['what', 'that whether', 'if or not', 'whether']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The committee} {V: is discussing} {O: {C: whether} {S: the festival} {V: should be postponed}}.

      Panitia membahas **apakah** festival ditunda atau tidak → *whether*.

      - *what* → clause-nya sudah lengkap.
      - *that whether* → dua connector.
      - *if or not* → *or not* tidak boleh langsung setelah *if*.

      - **Arti:** Panitia sedang membahas apakah festival itu sebaiknya ditunda.
      - **Kosakata:** *committee* = panitia · *discuss* = membahas · *postpone* = menunda
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: b06
    tier: B
    type: choice
    objective: subjunctive
    prompt: It is important that every student ____ the safety rules in the laboratory.
    choices: ['follows', 'follow', 'following', 'followed']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: It} {V: is} {O: important} {O: {C: that} {S: every student} {V: follow} {O: the safety rules} {K: in the laboratory}}.

      Pola *It is important / essential / necessary + that* juga memakai **V1 tanpa -s**: *every student follow*.

      - *follows* → bentuk biasa, bukan subjunctive.
      - *following* → bukan verb.
      - *followed* → bentuk lampau.

      - **Arti:** Penting bagi setiap mahasiswa untuk mematuhi aturan keselamatan di laboratorium.
      - **Kosakata:** *important* = penting · *follow* = mematuhi · *safety rules* = aturan keselamatan
    source: https://en.wikipedia.org/wiki/English_subjunctive
  - id: b07
    tier: B
    type: choice
    objective: word-order
    prompt: The teacher asked us ____.
    choices: ['where did we live', 'where do we live', 'we lived where', 'where we lived']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The teacher} {V: asked} {O: us} {O: {C: where} {S: we} {V: lived}}.

      Pertanyaan yang dilaporkan (*asked us ...*) berubah menjadi noun clause dengan urutan pernyataan: *where we lived*.

      - *where did we live* / *where do we live* → urutan pertanyaan.
      - *we lived where* → susunan salah.

      - **Arti:** Guru itu bertanya kepada kami di mana kami tinggal.
      - **Kosakata:** *ask* = bertanya · *live* = tinggal
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: b08
    tier: B
    type: choice
    objective: nc-subject
    prompt: ____ water boils at 100 degrees Celsius at sea level is a basic scientific fact.
    choices: ['That', 'What', 'It', 'Which']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: {C: That} water boils at 100 degrees Celsius at sea level} {V: is} {O: a basic scientific fact}.

      2 verb (*boils*, *is*) → butuh 1 connector. Clause *water boils ...* sudah lengkap, jadi connector-nya *That*.

      - *What* → clause harus kehilangan subject/object.
      - *It* → tanpa connector.
      - *Which* → butuh noun di depannya.

      - **Arti:** Bahwa air mendidih pada suhu 100 derajat Celsius di permukaan laut adalah fakta ilmiah dasar.
      - **Kosakata:** *boil* = mendidih · *degree* = derajat · *sea level* = permukaan laut · *scientific* = ilmiah
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: b09
    tier: B
    type: choice
    objective: word-order
    prompt: Researchers are studying ____ some people live longer than others.
    choices: ['why', 'what', 'that why', 'because']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: Researchers} {V: are studying} {O: {C: why} {S: some people} {V: live} {K: longer than others}}.

      Yang diteliti adalah **alasannya** (mengapa) → *why*, dengan urutan pernyataan.

      - *what* → clause sudah lengkap, jadi tidak ada posisi kosong untuk *what*.
      - *that why* → dua connector.
      - *because* → *are studying* butuh object, dan *because* tidak membentuk object.

      - **Arti:** Para peneliti sedang mempelajari mengapa sebagian orang hidup lebih lama daripada yang lain.
      - **Kosakata:** *researcher* = peneliti · *study* = mempelajari · *live longer* = hidup lebih lama
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: b10
    tier: B
    type: choice
    objective: word-order
    prompt: The guide explained ____ the temple was built without modern machines.
    choices: ['how', 'how was', 'how did', 'that how']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The guide} {V: explained} {O: {C: how} {S: the temple} {V: was built} {K: without modern machines}}.

      Noun clause: *how* + S + V (*the temple was built*).

      - *how was* → *was* jadi dobel (*how was the temple was built*).
      - *how did* → urutan pertanyaan.
      - *that how* → dua connector.

      - **Arti:** Pemandu menjelaskan bagaimana candi itu dibangun tanpa mesin modern.
      - **Kosakata:** *guide* = pemandu · *explain* = menjelaskan · *temple* = candi · *machine* = mesin
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: b11
    tier: B
    type: choice
    objective: subjunctive
    prompt: The professor suggested that the student ____ his thesis topic.
    choices: ['changes', 'changed', 'change', 'changing']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The professor} {V: suggested} {O: {C: that} {S: the student} {V: change} {O: his thesis topic}}.

      *suggest that* + S + **V1 tanpa -s**: *the student change*. Walaupun *suggested* bentuk lampau, verb di dalamnya tetap V1.

      - **Arti:** Profesor itu menyarankan agar mahasiswa tersebut mengganti topik skripsinya.
      - **Kosakata:** *suggest* = menyarankan · *change* = mengganti · *thesis* = skripsi, tesis · *topic* = topik
    source: https://en.wikipedia.org/wiki/English_subjunctive
  - id: b12
    tier: B
    type: choice
    objective: whether-if
    prompt: Many people wonder ____ life exists on other planets.
    choices: ['that', 'what', 'which', 'whether']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: Many people} {V: wonder} {O: {C: whether} {S: life} {V: exists} {K: on other planets}}.

      *wonder* (bertanya-tanya) diikuti pertanyaan ya/tidak → *whether* (apakah). *if* juga bisa di posisi ini, tapi tidak ada di pilihan.

      - *that* → "bahwa", tidak cocok dengan *wonder*.
      - *what* → clause sudah lengkap.
      - *which* → butuh noun di depannya.

      - **Arti:** Banyak orang bertanya-tanya apakah ada kehidupan di planet lain.
      - **Kosakata:** *wonder* = bertanya-tanya · *exist* = ada · *planet* = planet
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: b13
    tier: B
    type: choice
    objective: word-order
    prompt: I can't remember ____ I put my keys.
    choices: ['where', 'what', 'that', 'which']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: I} {V: can't remember} {O: {C: where} {S: I} {V: put} {O: my keys}}.

      Yang tidak diingat adalah **tempatnya** → *where*. Clause *I put my keys* sudah punya object, jadi *what* tidak cocok.

      - **Arti:** Aku tidak ingat di mana aku menaruh kunciku.
      - **Kosakata:** *remember* = ingat · *put* = menaruh · *key* = kunci
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: b14
    tier: B
    type: choice
    objective: that-what
    prompt: The fact ____ she won the competition surprised everyone.
    choices: ['what', 'which', 'whether', 'that']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The fact} {K: {C: that} she won the competition} {V: surprised} {O: everyone}.

      *The fact that* + clause lengkap = "kenyataan bahwa ...". Clause *she won the competition* lengkap.

      - *what* → clause harus kehilangan subject/object.
      - *which* → membuat adjective clause yang butuh posisi kosong.
      - *whether* → "apakah", tidak cocok dengan *the fact*.

      - **Arti:** Kenyataan bahwa dia memenangkan kompetisi itu mengejutkan semua orang.
      - **Kosakata:** *fact* = kenyataan, fakta · *win* (V2 *won*) = memenangkan · *competition* = kompetisi
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: b15
    tier: B
    type: choice
    objective: word-order
    prompt: Do you know how many students ____ the exam?
    choices: ['did they pass', 'passed', 'did pass', 'they passed']
    answer: B
    explanation: |
      **Kalimat lengkap:** {V: Do} {S: you} {V: know} {O: {C: how many students} passed the exam}?

      *how many students* sendiri sudah menjadi **subject** di dalam noun clause (berapa banyak siswa **yang** lulus), jadi langsung diikuti verb: *passed*.

      - *did they pass* / *did pass* → urutan pertanyaan.
      - *they passed* → subject ganda (*how many students* + *they*).

      - **Arti:** Apakah kamu tahu berapa banyak siswa yang lulus ujian itu?
      - **Kosakata:** *how many* = berapa banyak · *pass* = lulus · *exam* = ujian
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: b16
    tier: B
    type: choice
    style: error
    objective: word-order
    prompt: 'I [[cannot]] [[understand]] why [[did she]] [[leave]] so early.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: I} {V: cannot understand} {O: {C: why} {X: did she} leave so early}.

      Di dalam noun clause urutannya pernyataan: *why she left*. Bentuk *did she leave* adalah urutan pertanyaan.

      - **Perbaikan:** {S: I} {V: cannot understand} {O: {C: why} {S: she} {V: left} {K: so early}}.
      - **Arti:** Aku tidak mengerti mengapa dia pergi begitu awal.
      - **Kosakata:** *understand* = mengerti · *leave* (V2 *left*) = pergi · *early* = awal
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: b17
    tier: B
    type: choice
    style: error
    objective: nc-subject
    prompt: '[[What]] the [[students]] need [[most]] [[are]] more practice.'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: {C: What} the students need most} {X: are} {O: more practice}.

      Subject-nya adalah noun clause *What the students need most*. Noun clause sebagai subject = **tunggal**, jadi *is*. Kata *students* ada di dalam clause, bukan subject kalimat.

      - **Perbaikan:** {S: {C: What} the students need most} {V: is} {O: more practice}.
      - **Arti:** Yang paling dibutuhkan para siswa adalah lebih banyak latihan.
      - **Kosakata:** *need* = membutuhkan · *most* = paling · *practice* = latihan
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: b18
    tier: B
    type: choice
    style: error
    objective: subjunctive
    prompt: 'The doctor [[recommended]] that [[she]] [[takes]] a [[long]] rest.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The doctor} {V: recommended} {O: {C: that} {S: she} {X: takes} {O: a long rest}}.

      Setelah *recommend that*, verb memakai V1 tanpa -s: *she take*.

      - **Perbaikan:** {S: The doctor} {V: recommended} {O: {C: that} {S: she} {V: take} {O: a long rest}}.
      - **Arti:** Dokter itu menyarankan agar dia beristirahat panjang.
      - **Kosakata:** *recommend* = menyarankan · *take a rest* = beristirahat
    source: https://en.wikipedia.org/wiki/English_subjunctive
  - id: b19
    tier: B
    type: choice
    style: error
    objective: whether-if
    prompt: '[[If]] the meeting [[will]] [[happen]] is [[still]] unclear.'
    answer: A
    explanation: |
      **Bedah kalimat:** {S: {C: {X: If}} the meeting will happen} {V: is} {K: still} {O: unclear}.

      Noun clause di posisi **subject** (awal kalimat) harus memakai *Whether*, bukan *If*.

      - **Perbaikan:** {S: {C: Whether} the meeting will happen} {V: is} {K: still} {O: unclear}.
      - **Arti:** Apakah rapat itu akan terlaksana masih belum jelas.
      - **Kosakata:** *meeting* = rapat · *happen* = terjadi, terlaksana · *unclear* = belum jelas
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: b20
    tier: B
    type: choice
    style: error
    objective: that-what
    prompt: 'He [[told]] me [[what]] he [[would]] be late because of the [[traffic]].'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: He} {V: told} {O: me} {O: {X: what} he would be late because of the traffic}.

      Clause *he would be late* sudah lengkap. Clause lengkap memakai *that* (bahwa), bukan *what*.

      - **Perbaikan:** {S: He} {V: told} {O: me} {O: {C: that} {S: he} {V: would be} {O: late} {K: because of the traffic}}.
      - **Arti:** Dia memberi tahu aku bahwa dia akan terlambat karena macet.
      - **Kosakata:** *tell* (V2 *told*) = memberi tahu · *late* = terlambat · *traffic* = lalu lintas, macet
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: b21
    tier: B
    type: choice
    style: error
    objective: word-order
    prompt: 'Please [[tell]] me [[when]] [[does]] the [[train]] leave.'
    answer: C
    explanation: |
      **Bedah kalimat:** {V: Please tell} {O: me} {O: {C: when} {X: does} the train leave}.

      Noun clause tidak memakai *do/does* seperti pertanyaan. Urutannya: *when the train leaves*.

      - **Perbaikan:** {V: Please tell} {O: me} {O: {C: when} {S: the train} {V: leaves}}.
      - **Arti:** Tolong beri tahu aku kapan keretanya berangkat.
      - **Kosakata:** *when* = kapan · *train* = kereta · *leave* = berangkat
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: b22
    tier: B
    type: choice
    style: error
    objective: nc-subject
    prompt: '[[That]] she [[was]] chosen as the leader [[were]] a [[surprise]].'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: {C: That} she was chosen as the leader} {X: were} {O: a surprise}.

      Subject-nya noun clause → **tunggal**: *was*. Petunjuk lain: *a surprise* (satu kejutan).

      - **Perbaikan:** {S: {C: That} she was chosen as the leader} {V: was} {O: a surprise}.
      - **Arti:** Bahwa dia terpilih sebagai pemimpin adalah sebuah kejutan.
      - **Kosakata:** *choose* (V3 *chosen*) = memilih · *leader* = pemimpin · *surprise* = kejutan
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: b23
    tier: B
    type: choice
    style: error
    objective: whether-if
    prompt: 'The [[result]] depends [[on]] [[if]] the [[weather]] is good.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The result} {V: depends} {K: on {O: {X: if} the weather is good}}.

      Setelah preposition (*on*), pakai *whether*, bukan *if*.

      - **Perbaikan:** {S: The result} {V: depends} {K: on {O: {C: whether} the weather is good}}.
      - **Arti:** Hasilnya bergantung pada apakah cuacanya bagus.
      - **Kosakata:** *result* = hasil · *depend on* = bergantung pada · *weather* = cuaca
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: b24
    tier: B
    type: choice
    style: error
    objective: subjunctive
    prompt: 'The workers demanded [[that]] the company [[pays]] [[higher]] [[wages]].'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The workers} {V: demanded} {O: {C: that} {S: the company} {X: pays} {O: higher wages}}.

      Setelah *demand that*, verb memakai V1 tanpa -s: *the company pay*.

      - **Perbaikan:** {S: The workers} {V: demanded} {O: {C: that} {S: the company} {V: pay} {O: higher wages}}.
      - **Arti:** Para pekerja menuntut agar perusahaan membayar upah yang lebih tinggi.
      - **Kosakata:** *demand* = menuntut · *pay* = membayar · *wage* = upah
    source: https://en.wikipedia.org/wiki/English_subjunctive
  - id: b25
    tier: B
    type: choice
    style: error
    objective: word-order
    prompt: 'Nobody [[knows]] [[exactly]] [[how]] [[old is]] the tree.'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: Nobody} {V: knows} {K: exactly} {O: {C: how old} {X: is} the tree}.

      Di dalam noun clause, verb *is* harus di belakang subject: *how old the tree is*.

      - **Perbaikan:** {S: Nobody} {V: knows} {K: exactly} {O: {C: how old} {S: the tree} {V: is}}.
      - **Arti:** Tidak ada yang tahu persis berapa umur pohon itu.
      - **Kosakata:** *nobody* = tidak seorang pun · *exactly* = persis · *how old* = berapa umur · *tree* = pohon
    source: https://en.wikipedia.org/wiki/Content_clause

  # ---------------------------------------------------------------- Tier C: kalimat panjang & jebakan
  - id: c01
    tier: C
    type: choice
    objective: nc-subject
    prompt: ____ the Earth orbits the Sun was not widely accepted until the 17th century.
    choices: ['That', 'What', 'Because', 'It']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: {C: That} the Earth orbits the Sun} {V: was not widely accepted} {K: until the 17th century}.

      2 verb (*orbits*, *was accepted*) → butuh 1 connector, dan *was accepted* butuh subject. Clause *the Earth orbits the Sun* sudah lengkap → *That*.

      - *What* → clause harus kehilangan subject/object.
      - *Because* → *was accepted* jadi tanpa subject.
      - *It* → tanpa connector.

      - **Arti:** Bahwa Bumi mengelilingi Matahari tidak diterima secara luas sampai abad ke-17.
      - **Kosakata:** *orbit* = mengorbit, mengelilingi · *widely* = secara luas · *accept* = menerima · *until* = sampai
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: c02
    tier: C
    type: choice
    style: error
    objective: word-order
    prompt: 'Historians still [[debate]] [[how]] the ancient city [[was]] abandoned and [[why did]] its people leave.'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: Historians} {K: still} {V: debate} {O: {C: how} the ancient city was abandoned} {C: and} {O: {X: why did} its people leave}.

      Ada dua noun clause sebagai object. Yang pertama benar (*how the city was abandoned*). Yang kedua memakai urutan pertanyaan (*why did its people leave*). Harusnya *why its people left*.

      - **Perbaikan:** … {C: and} {O: {C: why} {S: its people} {V: left}}.
      - **Arti:** Para sejarawan masih memperdebatkan bagaimana kota kuno itu ditinggalkan dan mengapa penduduknya pergi.
      - **Kosakata:** *historian* = sejarawan · *debate* = memperdebatkan · *ancient* = kuno · *abandon* = meninggalkan
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: c03
    tier: C
    type: choice
    objective: whether-if
    prompt: The survey asked residents ____ satisfied with the new public parks.
    choices: ['whether they were', 'were they', 'whether were they', 'that whether they were']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The survey} {V: asked} {O: residents} {O: {C: whether} {S: they} {V: were} {O: satisfied} {K: with the new public parks}}.

      Pertanyaan ya/tidak yang dilaporkan → *whether* + urutan pernyataan (*they were*).

      - *were they* → urutan pertanyaan tanpa connector.
      - *whether were they* → urutan pertanyaan.
      - *that whether* → dua connector.

      - **Arti:** Survei itu menanyakan kepada warga apakah mereka puas dengan taman-taman umum yang baru.
      - **Kosakata:** *survey* = survei · *resident* = warga · *satisfied* = puas · *public park* = taman umum
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: c04
    tier: C
    type: choice
    style: error
    objective: subjunctive
    prompt: 'It [[is]] essential that each applicant [[submits]] [[all]] documents [[before]] the deadline.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: It} {V: is} {O: essential} {O: {C: that} {S: each applicant} {X: submits} {O: all documents} {K: before the deadline}}.

      *It is essential that* termasuk pola subjunctive, sama seperti *It is important that*. Verb-nya V1 tanpa -s: *submit*.

      - **Perbaikan:** … {C: that} {S: each applicant} {V: submit} {O: all documents} …
      - **Arti:** Sangat penting bagi setiap pelamar untuk menyerahkan semua dokumen sebelum batas waktu.
      - **Kosakata:** *essential* = sangat penting · *applicant* = pelamar · *submit* = menyerahkan · *deadline* = batas waktu
    source: https://en.wikipedia.org/wiki/English_subjunctive
  - id: c05
    tier: C
    type: choice
    objective: that-what
    prompt: ____ caused the bridge to collapse has not yet been determined.
    choices: ['Which', 'What', 'That', 'It']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: {C: What} caused the bridge to collapse} {V: has not yet been determined}.

      *caused* butuh subject: **apa** yang menyebabkan? *What* mengisi posisi subject di dalam clause sekaligus menjadi connector.

      - *That* → clause *caused the bridge...* tidak punya subject, jadi tidak lengkap.
      - *Which* → butuh noun di depannya.
      - *It* → dua verb tanpa connector.

      - **Arti:** Apa yang menyebabkan jembatan itu runtuh belum dapat dipastikan.
      - **Kosakata:** *cause* = menyebabkan · *collapse* = runtuh · *determine* = memastikan, menentukan
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: c06
    tier: C
    type: choice
    objective: that-what
    prompt: The museum guide could not explain ____ in the ancient manuscript.
    choices: ['what was written', 'what written', 'was written what', 'what did write']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The museum guide} {V: could not explain} {O: {C: what} was written in the ancient manuscript}.

      *what* menjadi subject di dalam clause (apa **yang** ditulis), lalu diikuti verb pasif lengkap *was written*.

      - *what written* → V3 tanpa *be*, jadi tidak ada verb.
      - *was written what* → susunan terbalik.
      - *what did write* → urutan pertanyaan, dan maknanya aktif.

      - **Arti:** Pemandu museum tidak bisa menjelaskan apa yang tertulis dalam naskah kuno itu.
      - **Kosakata:** *explain* = menjelaskan · *write* (V3 *written*) = menulis · *manuscript* = naskah
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: c07
    tier: C
    type: choice
    style: error
    objective: nc-subject
    prompt: '[[What]] scientists [[have]] discovered about deep-sea creatures [[suggest]] that [[many]] species remain unknown.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: {C: What} scientists have discovered about deep-sea creatures} {X: suggest} {O: {C: that} {S: many species} {V: remain} {O: unknown}}.

      Subject utamanya noun clause panjang *What scientists have discovered...* → **tunggal**: *suggests*. Jangan terkecoh oleh *scientists* dan *creatures*.

      - **Perbaikan:** {S: {C: What} scientists have discovered about deep-sea creatures} {V: suggests} …
      - **Arti:** Apa yang telah ditemukan para ilmuwan tentang makhluk laut dalam menunjukkan bahwa banyak spesies masih belum diketahui.
      - **Kosakata:** *discover* = menemukan · *deep-sea* = laut dalam · *creature* = makhluk · *suggest* = menunjukkan · *remain* = tetap
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: c08
    tier: C
    type: choice
    objective: nc-subject
    prompt: Whether the new policy will reduce traffic ____ on how many people use the new bus lanes.
    choices: ['depending', 'depend', 'depends', 'to depend']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: {C: Whether} the new policy will reduce traffic} {V: depends} {K: on {O: {C: how many people} use the new bus lanes}}.

      Ada dua noun clause: satu sebagai subject (*Whether...*), satu sebagai object of preposition (*how many people use...*). Subject noun clause → tunggal: *depends*.

      - *depend* → jamak.
      - *depending* / *to depend* → bukan verb utama.

      - **Arti:** Apakah kebijakan baru itu akan mengurangi kemacetan bergantung pada berapa banyak orang yang menggunakan jalur bus baru.
      - **Kosakata:** *policy* = kebijakan · *reduce* = mengurangi · *traffic* = lalu lintas, kemacetan · *bus lane* = jalur bus
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: c09
    tier: C
    type: choice
    style: error
    objective: that-what
    prompt: 'The organizers were [[worried]] [[about]] [[that]] not enough people [[would]] attend.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The organizers} {V: were} {O: worried} {K: about {X: that} not enough people would attend}.

      *that* **tidak bisa** menjadi object of preposition. Pilihannya: buang *about* (*worried that ...*), atau pakai *the fact that*.

      - **Perbaikan:** {S: The organizers} {V: were} {O: worried} {O: {C: that} {S: not enough people} {V: would attend}}.
      - **Arti:** Para penyelenggara khawatir bahwa tidak cukup banyak orang yang akan hadir.
      - **Kosakata:** *organizer* = penyelenggara · *worried* = khawatir · *enough* = cukup · *attend* = hadir
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: c10
    tier: C
    type: choice
    objective: that-what
    prompt: Some linguists believe ____ all human languages share certain basic structures.
    choices: ['what', 'that', 'about', 'whether that']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: Some linguists} {V: believe} {O: {C: that} {S: all human languages} {V: share} {O: certain basic structures}}.

      Clause setelah isian lengkap (S + V + O), jadi pakai *that*.

      - *what* → tidak ada posisi kosong di dalam clause.
      - *about* → preposition, tidak bisa diikuti clause.
      - *whether that* → dua connector.

      - **Arti:** Sebagian ahli bahasa percaya bahwa semua bahasa manusia memiliki struktur dasar tertentu yang sama.
      - **Kosakata:** *linguist* = ahli bahasa · *share* = sama-sama memiliki · *certain* = tertentu · *structure* = struktur
    source: https://en.wikipedia.org/wiki/Content_clause
  - id: c11
    tier: C
    type: choice
    objective: subjunctive
    prompt: The new regulation requires that every motorcycle rider ____ a helmet at all times.
    choices: ['wears', 'wearing', 'to wear', 'wear']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The new regulation} {V: requires} {O: {C: that} {S: every motorcycle rider} {V: wear} {O: a helmet} {K: at all times}}.

      *require that* (mewajibkan agar) juga pola subjunctive → V1 tanpa -s: *wear*, walaupun subject-nya *every motorcycle rider* (tunggal).

      - *wears* → bentuk biasa.
      - *wearing* / *to wear* → bukan verb utama.

      - **Arti:** Peraturan baru mewajibkan setiap pengendara sepeda motor memakai helm setiap saat.
      - **Kosakata:** *regulation* = peraturan · *require* = mewajibkan · *rider* = pengendara · *wear* = memakai · *at all times* = setiap saat
    source: https://en.wikipedia.org/wiki/English_subjunctive
  - id: c12
    tier: C
    type: choice
    style: error
    objective: nc-subject
    prompt: 'The question [[of]] [[whether]] the dam [[should]] be built [[have]] divided the community.'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The question} {K: of {O: {C: whether} the dam should be built}} {X: have} {V: divided} {O: the community}.

      Coret *of whether the dam should be built*. Subject aslinya *The question* (tunggal), jadi *has divided*. *whether* setelah preposition *of* sudah benar.

      - **Perbaikan:** {S: The question} {K: of whether the dam should be built} {V: has divided} {O: the community}.
      - **Arti:** Pertanyaan tentang apakah bendungan itu perlu dibangun telah memecah belah masyarakat.
      - **Kosakata:** *dam* = bendungan · *divide* = memecah belah · *community* = masyarakat
    source: https://en.wikipedia.org/wiki/Content_clause

---

# Noun Clause

**Noun clause** adalah clause (punya S + V sendiri) yang menggantikan posisi sebuah **noun**. Karena
punya connector sendiri, verb di dalamnya sah, dan rumus *verb utama = connector + 1* tetap berlaku.

```text
I know  the answer.                     ← noun biasa
I know  what the answer is.             ← noun clause (punya S + V sendiri)
```

| Label | Di modul ini dipakai untuk |
|---|---|
| {S: S} | Subject. Kalau isinya noun clause, ditulis {S: {C: What} he said} |
| {V: V} | Verb utama |
| {O: O} | Object. Bisa berupa noun clause |
| {C: C} | Connector noun clause: *that, what, whether, if, who, where, how...* |
| {X: X} | Bagian yang salah |

## Di BEPT muncul seperti ini

**Structure:**

> ____ the city needs is a better public transportation system.
>
> (A) That · (B) What · (C) Which · (D) It

{S: {C: What} the city needs} {V: is} {O: a better public transportation system}.

Ada 2 verb (*needs*, *is*), jadi butuh 1 connector. *needs* kehilangan object (butuh **apa**?), jadi
connector-nya harus *What*. Jawabannya **(B)**.

*Arti: Yang dibutuhkan kota itu adalah sistem transportasi umum yang lebih baik.*

**Written Expression:**

> I *cannot* (A) *understand* (B) why *did she* (C) *leave* (D) so early.

{S: I} {V: cannot understand} {O: {C: why} {X: did she} leave so early}.

Di dalam noun clause, urutannya pernyataan: *why she left*. Jawabannya **(C)**.

*Arti: Aku tidak mengerti mengapa dia pergi begitu awal.*

## Posisi noun clause

| Posisi | Contoh | Arti |
|---|---|---|
| Subject | {S: {C: What} he said} {V: surprised} {O: everyone}. | Apa yang dia katakan mengejutkan semua orang. |
| Object | {S: I} {V: know} {O: {C: where} she lives}. | Aku tahu di mana dia tinggal. |
| Object of preposition | {S: It} {V: depends} {K: on {O: {C: whether} it rains}}. | Tergantung apakah hujan. |
| Setelah *be* | {S: The problem} {V: is} {O: {C: that} we have no money}. | Masalahnya adalah kami tidak punya uang. |
| Setelah *It is + adj* | {S: It} {V: is} {O: clear} {O: {C: that} he lied}. | Jelas bahwa dia berbohong. |

> [!WARNING]
> Noun clause sebagai **subject** selalu dihitung **tunggal**:
> *What the students need **is** practice.* Bukan *are*, walaupun di dalamnya ada *students*.

## Aturan 1: urutan pernyataan, bukan pertanyaan

| Pertanyaan langsung | Di dalam noun clause |
|---|---|
| Where **does he live**? | I don't know where **he lives**. |
| What time **does the store open**? | Tell me what time **the store opens**. |
| How old **is the tree**? | Nobody knows how old **the tree is**. |
| Why **did she leave**? | I can't understand why **she left**. |

*Arti: Di mana dia tinggal · Jam berapa toko buka · Berapa umur pohon itu · Mengapa dia pergi.*

> [!TIP]
> Di soal Structure, pilihan yang memuat **do / does / did** atau **verb sebelum subject** setelah
> kata tanya hampir selalu salah, kecuali kalimatnya sendiri memang pertanyaan langsung.

Kalau kata tanya **sendiri** adalah subject di dalam clause, ia langsung diikuti verb:

{S: No one} {V: knows} {O: {C: who} designed Borobudur}. → *who* = subject dari *designed*

*Arti: Tidak ada yang tahu siapa yang merancang Borobudur.*

## Aturan 2: that atau what?

| Connector | Clause setelahnya | Contoh | Arti |
|---|---|---|---|
| **that** (bahwa) | **lengkap** | I believe **that** {S: honesty} {V: is} {O: important}. | Aku percaya bahwa kejujuran itu penting. |
| **what** (apa yang) | **kehilangan** subject/object | She showed me **what** {S: she} {V: had bought} ___. | Dia menunjukkan apa yang dia beli. |

```mermaid
flowchart TD
  A["Celah di depan clause"] --> B{"Clause setelahnya lengkap? (S + V + O kalau perlu)"}
  B -->|lengkap| C["that (atau whether / if untuk 'apakah')"]
  B -->|kehilangan S atau O| D["what / who / which"]
  C --> E{"Ada preposition tepat sebelum celah?"}
  E -->|ya| F["Jangan that / if → pakai whether, what, atau the fact that"]
  E -->|tidak| G["that boleh"]
```

> [!WARNING]
> **that tidak bisa jadi object of preposition.**
> ❌ *worried about **that** nobody would come* → ✅ *worried **that** nobody would come* atau
> ✅ *worried about **the fact that** nobody would come*.

## Aturan 3: whether atau if?

Keduanya berarti "apakah". Di tiga tempat ini **hanya whether** yang benar:

| Posisi | ❌ if | ✅ whether |
|---|---|---|
| Di awal kalimat (subject) | *If he will come is uncertain.* | *Whether he will come is uncertain.* |
| Setelah preposition | *It depends on if it rains.* | *It depends on whether it rains.* |
| Langsung + *or not* | *I wonder if or not ...* | *I wonder whether or not ...* |

*Arti: Apakah dia akan datang belum pasti · Tergantung apakah hujan · Aku bertanya-tanya apakah ... atau tidak.*

## Aturan 4: recommend that he **take** (subjunctive)

Setelah kata kerja / ungkapan "menyuruh, menyarankan, menuntut", verb di dalam *that*-clause memakai
**V1 tanpa -s, untuk semua subject**. Bentuk *be* menjadi **be**.

```text
recommend / suggest / insist / demand / request / require / ask / urge
It is important / essential / necessary / vital
            +  that  +  S  +  V1 (tanpa -s, tanpa to)
```

| ❌ Salah | ✅ Benar | Arti |
|---|---|---|
| The doctor recommended that he {X: drinks} water. | ... that he {V: drink} water. | Dokter menyarankan agar dia minum air. |
| It is important that she {X: is} on time. | ... that she {V: be} on time. | Penting agar dia tepat waktu. |
| They demanded that the company {X: pays} more. | ... that the company {V: pay} more. | Mereka menuntut agar perusahaan membayar lebih. |

## Bentuk pendek: wh- + to V1

Kalau pelakunya sama dengan subject utama dan maknanya "harus/sebaiknya":

| Lengkap | Pendek | Arti |
|---|---|---|
| I don't know what I should do. | I don't know **what to do**. | Aku tidak tahu harus berbuat apa. |
| She asked how she could get there. | She asked **how to get** there. | Dia bertanya bagaimana cara ke sana. |

## Ringkasan satu layar

| Cek | Aturan |
|---|---|
| Fungsi | noun clause = subject / object / object of preposition |
| Hitung | verb utama = connector + 1 (connector noun clause ikut dihitung) |
| Subject | noun clause sebagai subject → verb **tunggal** |
| Urutan | wh-word + **S + V** (tanpa do/does/did) |
| that vs what | clause lengkap → that · kehilangan S/O → what |
| whether vs if | awal kalimat / setelah preposition / + or not → **whether** |
| Subjunctive | recommend / suggest / insist / It is important + that + S + **V1** |
