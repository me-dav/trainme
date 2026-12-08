---
format: 1
id: bept-pronoun
course:
  slug: bept
  title: BEPT
  description: Persiapan Brawijaya English Proficiency Test (format TOEFL ITP) — Structure & Written Expression, Reading, Listening.
title: Pronoun
summary: 'Bentuk pronoun sesuai posisi (I/me/my/mine), its vs it''s, pronoun harus cocok dengan noun yang diwakilinya (the company → its), reflexive (themselves), dan subject ganda (The man he).'
order: 14
version: 1
status: draft
updated: '2026-12-08'
quiz:
  A: 15
  B: 10
  C: 7
objectives:
  - id: case
    text: 'Subject (I, he, they) vs object (me, him, them): setelah verb dan preposition pakai object'
  - id: possessive
    text: 'Possessive adjective (my, its, their + noun) vs possessive pronoun (mine, yours, theirs); its vs it''s'
  - id: agreement
    text: 'Pronoun cocok jumlah dan jenis dengan noun yang diwakili (company → its, students → their)'
  - id: reflexive
    text: 'Reflexive: myself, themselves, by himself; tidak ada hisself / theirselves'
  - id: redundant
    text: 'Pronoun ganda: The man he..., dan that / those untuk mengganti noun'
sources:
  - title: ETS — TOEFL ITP Test Content (Structure and Written Expression)
    url: https://www.ets.org/toefl/itp/test-content.html
  - title: Purdue OWL — Pronoun Case
    url: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - title: Purdue OWL — Reflexive Pronouns
    url: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/reflexive_pronouns.html
  - title: Purdue OWL — Pronouns (Multilingual Students)
    url: https://owl.purdue.edu/owl/multilingual/multilingual_students/pronouns/index.html
questions:
  # ---------------------------------------------------------------- Tier A: mengenali pola
  - id: a01
    tier: A
    type: choice
    objective: case
    prompt: ____ went to the library yesterday.
    choices: ['We', 'Us']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: We} {V: went} {K: to the library yesterday}.

      Posisi **subject** (sebelum verb) → subject pronoun: *We*.

      - *Us* → object pronoun, dipakai setelah verb atau preposition.

      - **Arti:** Kami pergi ke perpustakaan kemarin.
      - **Kosakata:** *library* = perpustakaan · *yesterday* = kemarin
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: a02
    tier: A
    type: choice
    objective: case
    prompt: The teacher gave ____ a difficult task.
    choices: ['they', 'them']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The teacher} {V: gave} {O: them} {O: a difficult task}.

      Setelah verb (*gave*) → posisi **object**: *them*.

      - *they* → subject pronoun.

      - **Arti:** Guru itu memberi mereka tugas yang sulit.
      - **Kosakata:** *give* (V2 *gave*) = memberi · *task* = tugas · *difficult* = sulit
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: a03
    tier: A
    type: choice
    objective: possessive
    prompt: The cat is licking ____ paw.
    choices: ['its', "it's"]
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The cat} {V: is licking} {O: its paw}.

      **its** = miliknya (possessive, tanpa apostrof).

      - *it's* = *it is* / *it has*: "kucing itu menjilat dia adalah kaki". Tidak masuk akal.

      - **Arti:** Kucing itu sedang menjilati kakinya.
      - **Kosakata:** *lick* = menjilat · *paw* = kaki (hewan)
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: a04
    tier: A
    type: choice
    objective: possessive
    prompt: This book is not mine. It is ____.
    choices: ['your', 'yours']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: It} {V: is} {O: yours}.

      Tidak ada noun setelahnya → **possessive pronoun** (berdiri sendiri): *yours*.

      - *your* → harus diikuti noun (*your book*).

      - **Arti:** Buku ini bukan milikku. Ini milikmu.
      - **Kosakata:** *mine* = milikku · *yours* = milikmu
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: a05
    tier: A
    type: choice
    objective: case
    prompt: This secret is between you and ____.
    choices: ['I', 'myself', 'me', 'mine']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: This secret} {V: is} {K: between you and me}.

      Setelah **preposition** (*between*) → object pronoun: *me*. Walaupun ada *you and*, kasusnya tetap object.

      - *I* → subject.
      - *myself* → reflexive, butuh subject *I* di kalimat yang sama.
      - *mine* → milikku.

      - **Arti:** Rahasia ini hanya antara kamu dan aku.
      - **Kosakata:** *secret* = rahasia · *between* = antara
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: a06
    tier: A
    type: choice
    objective: agreement
    prompt: The students forgot to bring ____ books.
    choices: ['his', 'her', 'its', 'their']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The students} {V: forgot} {O: to bring their books}.

      *The students* (jamak) → **their**.

      - *his* / *her* / *its* → untuk tunggal.

      - **Arti:** Para siswa lupa membawa buku mereka.
      - **Kosakata:** *forget* (V2 *forgot*) = lupa · *bring* = membawa
    source: https://owl.purdue.edu/owl/multilingual/multilingual_students/pronouns/index.html
  - id: a07
    tier: A
    type: choice
    objective: reflexive
    prompt: She taught ____ to play the guitar.
    choices: ['her', 'hers', 'herself', 'she']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: She} {V: taught} {O: herself} {K: to play the guitar}.

      Subject dan object **orang yang sama** → reflexive: *herself* (dirinya sendiri).

      - *her* → orang lain (perempuan lain).
      - *hers* → miliknya.
      - *she* → subject.

      - **Arti:** Dia belajar sendiri bermain gitar.
      - **Kosakata:** *teach* (V2 *taught*) = mengajari · *herself* = dirinya sendiri · *guitar* = gitar
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/reflexive_pronouns.html
  - id: a08
    tier: A
    type: choice
    objective: redundant
    prompt: 'Diagnosis kalimat ini: *My father he works in a bank.*'
    choices: ['Sudah benar', 'Kurang verb', 'Kurang object', 'Subject ganda: hapus he']
    answer: D
    explanation: |
      **Bedah kalimat:** {S: My father} {X: he} {V: works} {K: in a bank}.

      *My father* dan *he* adalah orang yang sama, jadi subject-nya dobel. Hapus *he*.

      - **Perbaikan:** {S: My father} {V: works} {K: in a bank}.
      - **Arti:** Ayahku bekerja di sebuah bank.
      - **Kosakata:** *father* = ayah · *work* = bekerja · *bank* = bank
    source: https://owl.purdue.edu/owl/multilingual/multilingual_students/pronouns/index.html
  - id: a09
    tier: A
    type: choice
    objective: agreement
    prompt: The company announced ____ new policy last week.
    choices: ['its', 'their', 'it', "it's"]
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The company} {V: announced} {O: its new policy} {K: last week}.

      *The company* (satu perusahaan, benda) → **its**. Di BEPT, nama organisasi diperlakukan tunggal.

      - *their* → jamak.
      - *it* → bukan bentuk possessive.
      - *it's* → *it is*.

      - **Arti:** Perusahaan itu mengumumkan kebijakan barunya minggu lalu.
      - **Kosakata:** *company* = perusahaan · *announce* = mengumumkan · *policy* = kebijakan
    source: https://owl.purdue.edu/owl/multilingual/multilingual_students/pronouns/index.html
  - id: a10
    tier: A
    type: choice
    objective: case
    prompt: My sister and ____ are going to Bali.
    choices: ['me', 'I', 'myself', 'mine']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: My sister and I} {V: are going} {K: to Bali}.

      Bagian dari **subject** → subject pronoun: *I*. Trik: hapus *My sister and* → *I am going* (bukan *me am going*).

      - *me* → object. *myself* → reflexive. *mine* → milikku.

      - **Arti:** Kakakku dan aku akan pergi ke Bali.
      - **Kosakata:** *sister* = saudara perempuan · *be going to* = akan pergi ke
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: a11
    tier: A
    type: choice
    objective: possessive
    prompt: ____ raining heavily, so take an umbrella.
    choices: ['Its', 'It', "It's", 'Itself']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: It} {V: 's raining} {K: heavily}, {C: so} {V: take} {O: an umbrella}.

      *___ raining* → butuh subject + *is*: **It's** = *It is*.

      - *Its* → milik, bukan *it is*.
      - *It* → tanpa *is*.
      - *Itself* → reflexive.

      - **Arti:** Hujan turun deras, jadi bawalah payung.
      - **Kosakata:** *rain heavily* = hujan deras · *umbrella* = payung
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: a12
    tier: A
    type: choice
    objective: reflexive
    prompt: The children cleaned the room by ____.
    choices: ['theirself', 'theirselves', 'them', 'themselves']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The children} {V: cleaned} {O: the room} {K: by themselves}.

      *by + reflexive* = sendiri (tanpa bantuan). Jamak → **themselves**.

      - *theirself* / *theirselves* → bentuk yang tidak ada.
      - *them* → *by them* berarti oleh orang lain.

      - **Arti:** Anak-anak membersihkan kamar itu sendiri.
      - **Kosakata:** *clean* = membersihkan · *by themselves* = sendiri
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/reflexive_pronouns.html
  - id: a13
    tier: A
    type: choice
    objective: case
    prompt: Please send the report to ____ by Friday.
    choices: ['him', 'he', 'his', 'himself']
    answer: A
    explanation: |
      **Kalimat lengkap:** {V: Please send} {O: the report} {K: to him by Friday}.

      Setelah preposition (*to*) → object pronoun: *him*.

      - *he* → subject. *his* → miliknya.
      - *himself* → reflexive, tidak ada *he* sebagai subject.

      - **Arti:** Tolong kirimkan laporannya kepadanya paling lambat hari Jumat.
      - **Kosakata:** *send* = mengirim · *report* = laporan · *by Friday* = paling lambat Jumat
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: a14
    tier: A
    type: choice
    objective: redundant
    prompt: The weather in Bandung is cooler than ____ in Jakarta.
    choices: ['it', 'that', 'those', 'this']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The weather in Bandung} {V: is} {O: cooler} {K: than that in Jakarta}.

      **that** menggantikan noun tunggal yang sudah disebut (*the weather*) supaya tidak diulang.

      - *it* → tidak bisa diikuti *in Jakarta* seperti ini.
      - *those* → jamak.
      - *this* → tidak dipakai sebagai pengganti dalam perbandingan.

      - **Arti:** Cuaca di Bandung lebih sejuk daripada cuaca di Jakarta.
      - **Kosakata:** *weather* = cuaca · *cooler* = lebih sejuk
    source: https://owl.purdue.edu/owl/multilingual/multilingual_students/pronouns/index.html
  - id: a15
    tier: A
    type: choice
    objective: possessive
    prompt: Bentuk yang **berdiri sendiri tanpa noun** di belakangnya adalah ...
    choices: ['my', 'their', 'ours', 'her']
    answer: C
    explanation: |
      **Possessive pronoun** (*mine, yours, his, hers, ours, theirs*) berdiri sendiri. **Possessive adjective** (*my, your, her, our, their*) harus diikuti noun.

      - {S: This house} {V: is} {O: ours}. ↔ {S: This} {V: is} {O: our house}.

      - **Arti:** Rumah ini milik kami. ↔ Ini rumah kami.
      - **Kosakata:** *ours* = milik kami · *our* = ... kami
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: a16
    tier: A
    type: choice
    objective: agreement
    prompt: The tree has lost most of ____ leaves.
    choices: ['their', 'his', 'it', 'its']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The tree} {V: has lost} {O: most of its leaves}.

      *The tree* (satu pohon, benda) → **its**.

      - *their* → jamak.
      - *his* → untuk laki-laki.
      - *it* → bukan bentuk possessive.

      - **Arti:** Pohon itu sudah kehilangan sebagian besar daunnya.
      - **Kosakata:** *lose* (V3 *lost*) = kehilangan · *most of* = sebagian besar · *leaf* (jamak *leaves*) = daun
    source: https://owl.purdue.edu/owl/multilingual/multilingual_students/pronouns/index.html
  - id: a17
    tier: A
    type: choice
    objective: case
    prompt: 'Diagnosis kalimat ini: *Him and his friend won the competition.*'
    choices: ['Him harus He (posisi subject)', 'Sudah benar', 'Kurang verb', 'Kurang object']
    answer: A
    explanation: |
      **Bedah kalimat:** {S: {X: Him} and his friend} {V: won} {O: the competition}.

      Bagian dari subject → subject pronoun: *He*. Trik: hapus *and his friend* → *He won* (bukan *Him won*).

      - **Perbaikan:** {S: He and his friend} {V: won} {O: the competition}.
      - **Arti:** Dia dan temannya memenangkan kompetisi itu.
      - **Kosakata:** *win* (V2 *won*) = memenangkan · *competition* = kompetisi
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: a18
    tier: A
    type: choice
    objective: reflexive
    prompt: 'Diagnosis kalimat ini: *He hurt hisself while playing football.*'
    choices: ['Sudah benar', 'hisself tidak ada: harus himself', 'Kurang subject', 'Kurang verb']
    answer: B
    explanation: |
      **Bedah kalimat:** {S: He} {V: hurt} {O: {X: hisself}} {K: while playing football}.

      Reflexive untuk *he* adalah **himself**. *hisself* tidak baku.

      - **Perbaikan:** {S: He} {V: hurt} {O: himself} {K: while playing football}.
      - **Arti:** Dia melukai dirinya sendiri saat bermain sepak bola.
      - **Kosakata:** *hurt* = melukai · *himself* = dirinya sendiri · *football* = sepak bola
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/reflexive_pronouns.html
  - id: a19
    tier: A
    type: choice
    objective: possessive
    prompt: Is this pen ____?
    choices: ['her', 'she', 'hers', "her's"]
    answer: C
    explanation: |
      **Kalimat lengkap:** {V: Is} {S: this pen} {O: hers}?

      Tidak ada noun setelahnya → possessive pronoun: **hers** (tanpa apostrof).

      - *her* → harus diikuti noun.
      - *she* → subject.
      - *her's* → possessive pronoun tidak pernah memakai apostrof.

      - **Arti:** Apakah pulpen ini miliknya?
      - **Kosakata:** *pen* = pulpen · *hers* = milik dia (perempuan)
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: a20
    tier: A
    type: choice
    objective: redundant
    prompt: The prices of vegetables are higher than ____ of meat this month.
    choices: ['that', 'it', 'them', 'those']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The prices of vegetables} {V: are} {O: higher} {K: than those of meat this month}.

      **those** menggantikan noun **jamak** yang sudah disebut (*the prices*).

      - *that* → untuk noun tunggal.
      - *it* / *them* → tidak bisa diikuti *of meat* sebagai pengganti.

      - **Arti:** Harga sayuran lebih tinggi daripada harga daging bulan ini.
      - **Kosakata:** *price* = harga · *vegetable* = sayuran · *meat* = daging
    source: https://owl.purdue.edu/owl/multilingual/multilingual_students/pronouns/index.html

  # ---------------------------------------------------------------- Tier B: format BEPT
  - id: b01
    tier: B
    type: choice
    objective: agreement
    prompt: The honeybee communicates the location of food by performing a dance with ____ body.
    choices: ['their', 'it', 'its', "it's"]
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The honeybee} {V: communicates} {O: the location of food} {K: by performing a dance with its body}.

      *The honeybee* (tunggal, hewan) → **its**.

      - *their* → jamak.
      - *it* → bukan possessive.
      - *it's* → *it is*.

      - **Arti:** Lebah madu menyampaikan lokasi makanan dengan melakukan tarian menggunakan tubuhnya.
      - **Kosakata:** *honeybee* = lebah madu · *communicate* = menyampaikan · *location* = lokasi · *perform* = melakukan · *dance* = tarian
    source: https://owl.purdue.edu/owl/multilingual/multilingual_students/pronouns/index.html
  - id: b02
    tier: B
    type: choice
    objective: redundant
    prompt: The Wright brothers ____ the first successful powered airplane in 1903.
    choices: ['built', 'they built', 'who built', 'they were built']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The Wright brothers} {V: built} {O: the first successful powered airplane} {K: in 1903}.

      Subject sudah ada (*The Wright brothers*), jadi cukup verb: *built*.

      - *they built* → subject ganda.
      - *who built* → jadi adjective clause, kalimatnya tidak punya verb utama.
      - *they were built* → subject ganda dan pasif.

      - **Arti:** Wright bersaudara membangun pesawat bermesin pertama yang berhasil pada tahun 1903.
      - **Kosakata:** *brothers* = bersaudara · *build* (V2 *built*) = membangun · *powered airplane* = pesawat bermesin
    source: https://owl.purdue.edu/owl/multilingual/multilingual_students/pronouns/index.html
  - id: b03
    tier: B
    type: choice
    objective: case
    prompt: The award was given to the researchers and ____ for the discovery.
    choices: ['I', 'myself', 'mine', 'me']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The award} {V: was given} {K: to the researchers and me for the discovery}.

      Setelah preposition *to* → object pronoun: *me*. Trik: hapus *the researchers and* → *to me*.

      - *I* → subject.
      - *myself* → reflexive, tidak ada *I* sebagai subject.
      - *mine* → milikku.

      - **Arti:** Penghargaan itu diberikan kepada para peneliti dan aku atas penemuan tersebut.
      - **Kosakata:** *award* = penghargaan · *researcher* = peneliti · *discovery* = penemuan
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: b04
    tier: B
    type: choice
    objective: redundant
    prompt: The rainfall in Bogor is much higher than ____ in other cities in Java.
    choices: ['those', 'that', 'it', 'one']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The rainfall in Bogor} {V: is} {O: much higher} {K: than that in other cities in Java}.

      *rainfall* tunggal (uncountable) → pengganti: **that**.

      - *those* → jamak.
      - *it* / *one* → tidak dipakai sebagai pengganti seperti ini dalam perbandingan.

      - **Arti:** Curah hujan di Bogor jauh lebih tinggi daripada curah hujan di kota-kota lain di Jawa.
      - **Kosakata:** *rainfall* = curah hujan · *much higher* = jauh lebih tinggi
    source: https://owl.purdue.edu/owl/multilingual/multilingual_students/pronouns/index.html
  - id: b05
    tier: B
    type: choice
    objective: agreement
    prompt: Coral polyps build ____ skeletons from calcium carbonate.
    choices: ['its', 'his', 'it', 'their']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: Coral polyps} {V: build} {O: their skeletons} {K: from calcium carbonate}.

      *Coral polyps* (jamak) → **their**.

      - *its* / *his* → tunggal.
      - *it* → bukan possessive.

      - **Arti:** Polip karang membangun kerangka mereka dari kalsium karbonat.
      - **Kosakata:** *coral polyp* = polip karang · *skeleton* = kerangka · *calcium carbonate* = kalsium karbonat
    source: https://owl.purdue.edu/owl/multilingual/multilingual_students/pronouns/index.html
  - id: b06
    tier: B
    type: choice
    objective: reflexive
    prompt: The software can update ____ automatically.
    choices: ['itself', 'its', 'it', 'themselves']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The software} {V: can update} {O: itself} {K: automatically}.

      Yang diperbarui adalah software itu **sendiri** → reflexive tunggal benda: *itself*.

      - *its* → possessive (butuh noun).
      - *it* → kurang jelas, terdengar seperti sesuatu yang lain.
      - *themselves* → jamak.

      - **Arti:** Perangkat lunak itu bisa memperbarui dirinya secara otomatis.
      - **Kosakata:** *update* = memperbarui · *itself* = dirinya sendiri · *automatically* = secara otomatis
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/reflexive_pronouns.html
  - id: b07
    tier: B
    type: choice
    objective: possessive
    prompt: Each country has ____ own traditions and customs.
    choices: ['their', "it's", 'its', 'his']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: Each country} {V: has} {O: its own traditions and customs}.

      *Each country* (tunggal, benda) → **its own**.

      - *their* → jamak.
      - *it's* → *it is*.
      - *his* → untuk laki-laki.

      - **Arti:** Setiap negara memiliki tradisi dan adat istiadatnya sendiri.
      - **Kosakata:** *each* = setiap · *own* = sendiri · *tradition* = tradisi · *custom* = adat istiadat
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: b08
    tier: B
    type: choice
    objective: case
    prompt: It was ____ who discovered the error in the data.
    choices: ['her', 'she', 'hers', 'herself']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: It} {V: was} {O: she} [{C: who} {V: discovered} {O: the error in the data}].

      Dalam bahasa formal (gaya BEPT), setelah *be* dipakai **subject pronoun**. Di sini *she* juga pelaku *discovered*.

      - *her* → umum dalam percakapan, tapi bukan bentuk formal.
      - *hers* → milik. *herself* → reflexive.

      - **Arti:** Dialah yang menemukan kesalahan pada data itu.
      - **Kosakata:** *discover* = menemukan · *error* = kesalahan
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: b09
    tier: B
    type: choice
    objective: redundant
    prompt: The museum, ____ in 1778, is the oldest in Southeast Asia.
    choices: ['it was founded', 'which it was founded', 'it founded', 'founded']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: The museum}, {K: founded in 1778}, {V: is} {O: the oldest in Southeast Asia}.

      Keterangan di antara koma cukup V3 (bentuk pendek dari *which was founded*). Tidak perlu *it*.

      - *it was founded* → clause tanpa connector.
      - *which it was founded* → *which* dan *it* dobel.
      - *it founded* → aktif dan tanpa connector.

      - **Arti:** Museum itu, yang didirikan pada tahun 1778, adalah yang tertua di Asia Tenggara.
      - **Kosakata:** *found* (V3 *founded*) = mendirikan · *the oldest* = yang tertua · *Southeast Asia* = Asia Tenggara
    source: https://owl.purdue.edu/owl/multilingual/multilingual_students/pronouns/index.html
  - id: b10
    tier: B
    type: choice
    objective: possessive
    prompt: The idea was ____, but the whole team developed it.
    choices: ['hers', 'her', 'she', "her's"]
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The idea} {V: was} {O: hers}, {C: but} {S: the whole team} {V: developed} {O: it}.

      Tidak ada noun setelahnya → possessive pronoun: **hers**.

      - *her* → butuh noun (*her idea*).
      - *she* → subject.
      - *her's* → tidak ada apostrof.

      - **Arti:** Idenya berasal darinya, tapi seluruh tim yang mengembangkannya.
      - **Kosakata:** *idea* = ide · *whole team* = seluruh tim · *develop* = mengembangkan
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: b11
    tier: B
    type: choice
    objective: reflexive
    prompt: The manager ____ answered every customer complaint.
    choices: ['herself personal', 'by her', 'herself', 'hers']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The manager} {O: herself} {V: answered} {O: every customer complaint}.

      Reflexive bisa dipakai untuk **penegasan** (dia sendiri, bukan orang lain): *The manager herself answered*.

      - *herself personal* → *personal* adalah adjective yang tidak cocok di sini.
      - *by her* → artinya "oleh dia", tapi posisinya salah.
      - *hers* → milik.

      - **Arti:** Manajer itu sendiri yang menanggapi setiap keluhan pelanggan.
      - **Kosakata:** *answer* = menanggapi, menjawab · *customer* = pelanggan · *complaint* = keluhan
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/reflexive_pronouns.html
  - id: b12
    tier: B
    type: choice
    objective: agreement
    prompt: When a seed is planted, ____ begins to absorb water from the soil.
    choices: ['they', 'its', 'which', 'it']
    answer: D
    explanation: |
      **Kalimat lengkap:** {C: When} {S: a seed} {V: is planted}, {S: it} {V: begins} {O: to absorb water} {K: from the soil}.

      *a seed* (tunggal) → subject pronoun **it**.

      - *they* → jamak.
      - *its* → possessive.
      - *which* → connector, membuat clause utama hilang.

      - **Arti:** Ketika sebuah benih ditanam, benih itu mulai menyerap air dari tanah.
      - **Kosakata:** *seed* = benih · *plant* = menanam · *absorb* = menyerap · *soil* = tanah
    source: https://owl.purdue.edu/owl/multilingual/multilingual_students/pronouns/index.html
  - id: b13
    tier: B
    type: choice
    objective: case
    prompt: The coach told ____ players to rest before the final match.
    choices: ['we', 'us', 'ours', 'ourselves']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: The coach} {V: told} {O: us players} {K: to rest before the final match}.

      *___ players* adalah object dari *told*. Pronoun di depan noun dalam posisi object → **us** (*us players*).

      - *we* → subject (*We players are tired*).
      - *ours* → milik kami.
      - *ourselves* → reflexive, butuh *we* sebagai subject.

      - **Arti:** Pelatih menyuruh kami para pemain untuk beristirahat sebelum pertandingan final.
      - **Kosakata:** *coach* = pelatih · *tell* (V2 *told*) = menyuruh · *rest* = beristirahat · *final match* = pertandingan final
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: b14
    tier: B
    type: choice
    objective: possessive
    prompt: The government has promised to protect ____ forests.
    choices: ['its', "it's", 'their', 'it']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The government} {V: has promised} {O: to protect its forests}.

      *The government* (satu lembaga, tunggal) → **its**. Verb-nya juga tunggal (*has*).

      - *it's* → *it is*.
      - *their* → jamak, tidak cocok dengan *has*.
      - *it* → bukan possessive.

      - **Arti:** Pemerintah telah berjanji untuk melindungi hutan-hutannya.
      - **Kosakata:** *government* = pemerintah · *promise* = berjanji · *protect* = melindungi · *forest* = hutan
    source: https://owl.purdue.edu/owl/multilingual/multilingual_students/pronouns/index.html
  - id: b15
    tier: B
    type: choice
    objective: redundant
    prompt: The students ____ passed the exam will receive certificates.
    choices: ['they', 'who they', 'who', 'whom']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: The students} [{C: who} {V: passed} {O: the exam}] {V: will receive} {O: certificates}.

      Butuh connector adjective clause untuk orang sebagai subject: **who**.

      - *they* → membuat dua clause tanpa connector.
      - *who they* → *who* sudah menjadi subject, jadi *they* dobel.
      - *whom* → bentuk object.

      - **Arti:** Siswa yang lulus ujian akan menerima sertifikat.
      - **Kosakata:** *pass* = lulus · *receive* = menerima · *certificate* = sertifikat
    source: https://owl.purdue.edu/owl/general_writing/grammar/relative_pronouns/index.html
  - id: b16
    tier: B
    type: choice
    style: error
    objective: agreement
    prompt: 'The [[dolphin]] uses [[their]] [[sense]] of [[echolocation]] to find food.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The dolphin} {V: uses} {O: {X: their} sense of echolocation} {K: to find food}.

      *The dolphin* (tunggal) → **its**.

      - **Perbaikan:** {S: The dolphin} {V: uses} {O: its sense of echolocation} {K: to find food}.
      - **Arti:** Lumba-lumba menggunakan indra ekolokasinya untuk mencari makanan.
      - **Kosakata:** *dolphin* = lumba-lumba · *sense* = indra · *echolocation* = ekolokasi · *find* = mencari
    source: https://owl.purdue.edu/owl/multilingual/multilingual_students/pronouns/index.html
  - id: b17
    tier: B
    type: choice
    style: error
    objective: case
    prompt: 'The [[director]] asked [[my colleague]] [[and]] [[I]] to present the report.'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The director} {V: asked} {O: my colleague and {X: I}} {K: to present the report}.

      Object dari *asked* → object pronoun: *me*. Trik: hapus *my colleague and* → *asked me*.

      - **Perbaikan:** {S: The director} {V: asked} {O: my colleague and me} {K: to present the report}.
      - **Arti:** Direktur meminta rekan kerjaku dan aku untuk mempresentasikan laporan.
      - **Kosakata:** *director* = direktur · *colleague* = rekan kerja · *present* = mempresentasikan
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: b18
    tier: B
    type: choice
    style: error
    objective: redundant
    prompt: '[[The volcano it]] [[erupted]] [[in]] 2010 and [[forced]] thousands of people to leave.'
    answer: A
    explanation: |
      **Bedah kalimat:** {S: The volcano} {X: it} {V: erupted} {K: in 2010} and {V: forced} {O: thousands of people} {K: to leave}.

      *The volcano* dan *it* adalah hal yang sama, jadi subject-nya dobel. Hapus *it*.

      - **Perbaikan:** {S: The volcano} {V: erupted} {K: in 2010} and {V: forced} …
      - **Arti:** Gunung berapi itu meletus pada tahun 2010 dan memaksa ribuan orang mengungsi.
      - **Kosakata:** *volcano* = gunung berapi · *erupt* = meletus · *force* = memaksa · *leave* = pergi, mengungsi
    source: https://owl.purdue.edu/owl/multilingual/multilingual_students/pronouns/index.html
  - id: b19
    tier: B
    type: choice
    style: error
    objective: possessive
    prompt: 'The [[museum]] [[is]] famous for [[it''s]] collection of [[ancient]] coins.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The museum} {V: is} {O: famous} {K: for {X: it's} collection of ancient coins}.

      Maknanya **milik** museum → *its* (tanpa apostrof). *it's* = *it is*.

      - **Perbaikan:** {S: The museum} {V: is} {O: famous} {K: for its collection of ancient coins}.
      - **Arti:** Museum itu terkenal dengan koleksi koin kunonya.
      - **Kosakata:** *famous for* = terkenal dengan · *collection* = koleksi · *ancient* = kuno · *coin* = koin
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: b20
    tier: B
    type: choice
    style: error
    objective: reflexive
    prompt: 'The [[volunteers]] [[built]] the [[school]] by [[theirselves]].'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: The volunteers} {V: built} {O: the school} {K: by {X: theirselves}}.

      Reflexive jamak yang benar: **themselves**. *theirselves* tidak baku.

      - **Perbaikan:** {S: The volunteers} {V: built} {O: the school} {K: by themselves}.
      - **Arti:** Para sukarelawan membangun sekolah itu sendiri.
      - **Kosakata:** *volunteer* = sukarelawan · *build* (V2 *built*) = membangun
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/reflexive_pronouns.html
  - id: b21
    tier: B
    type: choice
    style: error
    objective: case
    prompt: '[[Between]] you and [[I]], [[the plan]] [[will not]] work.'
    answer: B
    explanation: |
      **Bedah kalimat:** {K: Between you and {X: I}}, {S: the plan} {V: will not work}.

      Setelah preposition *between* → object pronoun: *me*. *I* sering dipakai karena terdengar "sopan", tapi secara grammar salah.

      - **Perbaikan:** {K: Between you and me}, {S: the plan} {V: will not work}.
      - **Arti:** Antara kita saja, rencana itu tidak akan berhasil.
      - **Kosakata:** *between you and me* = antara kita saja · *plan* = rencana · *work* = berhasil
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: b22
    tier: B
    type: choice
    style: error
    objective: case
    prompt: '[[Them]] who arrive late [[will not]] [[be allowed]] to enter [[the hall]].'
    answer: A
    explanation: |
      **Bedah kalimat:** {S: {X: Them} [who arrive late]} {V: will not be allowed} {O: to enter the hall}.

      Posisi subject, dan diikuti *who* (orang-orang yang ...) → **Those who**. *Them* adalah object pronoun dan tidak bisa menjadi subject.

      - **Perbaikan:** {S: Those} [{C: who} {V: arrive} {K: late}] {V: will not be allowed} {O: to enter the hall}.
      - **Arti:** Mereka yang datang terlambat tidak akan diizinkan masuk ke aula.
      - **Kosakata:** *those who* = mereka yang · *arrive late* = datang terlambat · *be allowed* = diizinkan · *hall* = aula
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: b23
    tier: B
    type: choice
    style: error
    objective: redundant
    prompt: 'The [[salaries]] of teachers are lower than [[that]] [[of]] [[doctors]].'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The salaries of teachers} {V: are} {O: lower} {K: than {X: that} of doctors}.

      Pengganti untuk *salaries* (jamak) → **those**.

      - **Perbaikan:** {S: The salaries of teachers} {V: are} {O: lower} {K: than those of doctors}.
      - **Arti:** Gaji guru lebih rendah daripada gaji dokter.
      - **Kosakata:** *salary* = gaji · *lower* = lebih rendah
    source: https://owl.purdue.edu/owl/multilingual/multilingual_students/pronouns/index.html
  - id: b24
    tier: B
    type: choice
    style: error
    objective: possessive
    prompt: 'This [[laptop]] is mine, and [[that]] one [[is]] [[your]].'
    answer: D
    explanation: |
      **Bedah kalimat:** {S: This laptop} {V: is} {O: mine}, {C: and} {S: that one} {V: is} {O: {X: your}}.

      Tidak ada noun setelahnya → possessive pronoun: **yours**.

      - **Perbaikan:** … {S: that one} {V: is} {O: yours}.
      - **Arti:** Laptop ini milikku, dan yang itu milikmu.
      - **Kosakata:** *mine* = milikku · *yours* = milikmu · *that one* = yang itu
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: b25
    tier: B
    type: choice
    style: error
    objective: case
    prompt: 'The [[prize]] [[was]] shared by [[she]] and her [[brother]].'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The prize} {V: was shared} {K: by {X: she} and her brother}.

      Setelah preposition *by* → object pronoun: *her*.

      - **Perbaikan:** {S: The prize} {V: was shared} {K: by her and her brother}.
      - **Arti:** Hadiah itu dibagi oleh dia dan saudara laki-lakinya.
      - **Kosakata:** *prize* = hadiah · *share* = membagi · *brother* = saudara laki-laki
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html

  # ---------------------------------------------------------------- Tier C: kalimat panjang & jebakan
  - id: c01
    tier: C
    type: choice
    objective: agreement
    prompt: Although the octopus has no bones, ____ can squeeze through openings as small as a coin.
    choices: ['they', 'it', 'its', 'which']
    answer: B
    explanation: |
      **Kalimat lengkap:** {C: Although} {S: the octopus} {V: has} {O: no bones}, {S: it} {V: can squeeze} {K: through openings as small as a coin}.

      Clause utama butuh subject yang mewakili *the octopus* (tunggal, hewan) → **it**.

      - *they* → jamak.
      - *its* → possessive, butuh noun.
      - *which* → connector, membuat clause utama hilang.

      - **Arti:** Meskipun gurita tidak memiliki tulang, ia bisa menyelinap melalui celah sekecil koin.
      - **Kosakata:** *octopus* = gurita · *bone* = tulang · *squeeze through* = menyelinap melalui · *opening* = celah · *coin* = koin
    source: https://owl.purdue.edu/owl/multilingual/multilingual_students/pronouns/index.html
  - id: c02
    tier: C
    type: choice
    style: error
    objective: agreement
    prompt: 'When [[scientists]] first studied [[the]] Rafflesia flower, [[they]] were amazed by [[their]] enormous size.'
    answer: D
    explanation: |
      **Bedah kalimat:** {C: When} {S: scientists} {K: first} {V: studied} {O: the Rafflesia flower}, {S: they} {V: were amazed} {K: by {X: their} enormous size}.

      Yang berukuran besar adalah **bunganya** (tunggal), bukan ilmuwannya → **its**. *they* sudah benar (mewakili *scientists*).

      - **Perbaikan:** … {S: they} {V: were amazed} {K: by its enormous size}.
      - **Arti:** Ketika para ilmuwan pertama kali meneliti bunga Rafflesia, mereka takjub dengan ukurannya yang sangat besar.
      - **Kosakata:** *study* = meneliti · *be amazed by* = takjub dengan · *enormous* = sangat besar · *size* = ukuran
    source: https://owl.purdue.edu/owl/multilingual/multilingual_students/pronouns/index.html
  - id: c03
    tier: C
    type: choice
    objective: redundant
    prompt: The temperature at the top of Mount Bromo is much lower than ____ at its base.
    choices: ['that', 'those', 'it', 'this one']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The temperature at the top of Mount Bromo} {V: is} {O: much lower} {K: than that at its base}.

      Pengganti noun tunggal (*the temperature*) dalam perbandingan → **that**.

      - *those* → jamak.
      - *it* / *this one* → tidak dipakai sebagai pengganti di sini.

      - **Arti:** Suhu di puncak Gunung Bromo jauh lebih rendah daripada suhu di kakinya.
      - **Kosakata:** *temperature* = suhu · *top* = puncak · *base* = kaki (gunung)
    source: https://owl.purdue.edu/owl/multilingual/multilingual_students/pronouns/index.html
  - id: c04
    tier: C
    type: choice
    style: error
    objective: case
    prompt: 'The committee selected [[him]] [[and]] [[I]] [[to represent]] the university at the conference.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The committee} {V: selected} {O: him and {X: I}} {K: to represent the university at the conference}.

      Object dari *selected* → keduanya harus object pronoun: *him and me*. *him* sudah benar.

      - **Perbaikan:** {S: The committee} {V: selected} {O: him and me} …
      - **Arti:** Panitia memilih dia dan aku untuk mewakili universitas di konferensi itu.
      - **Kosakata:** *select* = memilih · *represent* = mewakili · *conference* = konferensi
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: c05
    tier: C
    type: choice
    objective: redundant
    prompt: Gadjah Mada University, ____ in 1949, is one of the oldest universities in Indonesia.
    choices: ['it was established', 'which it was established', 'was established', 'established']
    answer: D
    explanation: |
      **Kalimat lengkap:** {S: Gadjah Mada University}, {K: established in 1949}, {V: is} {O: one of the oldest universities in Indonesia}.

      Keterangan di antara koma → bentuk pendek V3 *established* (dari *which was established*).

      - *it was established* → clause tanpa connector.
      - *which it was established* → *which* dan *it* dobel.
      - *was established* → verb kedua tanpa connector.

      - **Arti:** Universitas Gadjah Mada, yang didirikan pada tahun 1949, adalah salah satu universitas tertua di Indonesia.
      - **Kosakata:** *establish* = mendirikan · *one of the oldest* = salah satu yang tertua
    source: https://owl.purdue.edu/owl/multilingual/multilingual_students/pronouns/index.html
  - id: c06
    tier: C
    type: choice
    style: error
    objective: redundant
    prompt: 'The traders who came to the islands in the 15th century [[they]] [[brought]] [[spices]] back to [[Europe]].'
    answer: A
    explanation: |
      **Bedah kalimat:** {S: The traders} [{C: who} {V: came} {K: to the islands in the 15th century}] {X: they} {V: brought} {O: spices} {K: back to Europe}.

      Subject utamanya *The traders*. Setelah adjective clause selesai, *they* membuat subject dobel. Hapus *they*.

      - **Perbaikan:** {S: The traders} [{C: who} {V: came} …] {V: brought} {O: spices} {K: back to Europe}.
      - **Arti:** Para pedagang yang datang ke kepulauan itu pada abad ke-15 membawa rempah-rempah kembali ke Eropa.
      - **Kosakata:** *trader* = pedagang · *island* = pulau · *bring back* (V2 *brought*) = membawa kembali · *spice* = rempah
    source: https://owl.purdue.edu/owl/multilingual/multilingual_students/pronouns/index.html
  - id: c07
    tier: C
    type: choice
    objective: reflexive
    prompt: Many animals clean ____ to remove parasites from their fur or feathers.
    choices: ['them', 'their', 'themselves', 'itself']
    answer: C
    explanation: |
      **Kalimat lengkap:** {S: Many animals} {V: clean} {O: themselves} {K: to remove parasites from their fur or feathers}.

      Hewan membersihkan **dirinya sendiri** → reflexive jamak: *themselves*.

      - *them* → hewan lain.
      - *their* → possessive, butuh noun.
      - *itself* → tunggal.

      - **Arti:** Banyak hewan membersihkan dirinya untuk menyingkirkan parasit dari bulu mereka.
      - **Kosakata:** *clean* = membersihkan · *remove* = menyingkirkan · *parasite* = parasit · *fur* = bulu (rambut) · *feather* = bulu (burung)
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/reflexive_pronouns.html
  - id: c08
    tier: C
    type: choice
    style: error
    objective: possessive
    prompt: 'The university [[updated]] [[it''s]] [[admission]] requirements to include [[an]] English test.'
    answer: B
    explanation: |
      **Bedah kalimat:** {S: The university} {V: updated} {O: {X: it's} admission requirements} {K: to include an English test}.

      Maknanya milik universitas → **its**. *it's* = *it is*.

      - **Perbaikan:** {S: The university} {V: updated} {O: its admission requirements} …
      - **Arti:** Universitas itu memperbarui persyaratan penerimaannya dengan menambahkan tes bahasa Inggris.
      - **Kosakata:** *update* = memperbarui · *admission requirement* = persyaratan penerimaan · *include* = mencakup
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: c09
    tier: C
    type: choice
    objective: case
    prompt: The professor explained the theory to Rina and ____ after class.
    choices: ['me', 'I', 'myself', 'my']
    answer: A
    explanation: |
      **Kalimat lengkap:** {S: The professor} {V: explained} {O: the theory} {K: to Rina and me after class}.

      Setelah preposition *to* → object pronoun: *me*. Trik: hapus *Rina and* → *to me*.

      - *I* → subject.
      - *myself* → reflexive, tidak ada *I* sebagai subject.
      - *my* → butuh noun.

      - **Arti:** Profesor itu menjelaskan teorinya kepada Rina dan aku setelah kelas.
      - **Kosakata:** *explain* = menjelaskan · *theory* = teori · *after class* = setelah kelas
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: c10
    tier: C
    type: choice
    style: error
    objective: agreement
    prompt: 'Although the [[tiger]] is [[a]] solitary animal, [[it]] sometimes shares [[their]] prey with other tigers.'
    answer: D
    explanation: |
      **Bedah kalimat:** {C: Although} {S: the tiger} {V: is} {O: a solitary animal}, {S: it} {K: sometimes} {V: shares} {O: {X: their} prey} {K: with other tigers}.

      Yang punya mangsa adalah *the tiger* (tunggal) → **its**. *it* sudah benar.

      - **Perbaikan:** … {S: it} {K: sometimes} {V: shares} {O: its prey} {K: with other tigers}.
      - **Arti:** Meskipun harimau adalah hewan penyendiri, terkadang ia berbagi mangsanya dengan harimau lain.
      - **Kosakata:** *solitary* = penyendiri · *share* = berbagi · *prey* = mangsa
    source: https://owl.purdue.edu/owl/multilingual/multilingual_students/pronouns/index.html
  - id: c11
    tier: C
    type: choice
    objective: possessive
    prompt: Our research results were similar to ____, but we used a different method.
    choices: ['their', 'theirs', 'them', 'they']
    answer: B
    explanation: |
      **Kalimat lengkap:** {S: Our research results} {V: were} {O: similar} {K: to theirs}, {C: but} {S: we} {V: used} {O: a different method}.

      Tidak ada noun setelahnya, dan maknanya hasil **milik mereka** → possessive pronoun: *theirs* (= *their results*).

      - *their* → butuh noun.
      - *them* → membandingkan hasil dengan orang.
      - *they* → subject.

      - **Arti:** Hasil penelitian kami mirip dengan hasil penelitian mereka, tetapi kami memakai metode yang berbeda.
      - **Kosakata:** *result* = hasil · *similar to* = mirip dengan · *method* = metode
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/pronoun_case.html
  - id: c12
    tier: C
    type: choice
    style: error
    objective: reflexive
    prompt: 'The [[students]] [[prepared]] [[theirselves]] for the exam by [[forming]] study groups.'
    answer: C
    explanation: |
      **Bedah kalimat:** {S: The students} {V: prepared} {O: {X: theirselves}} {K: for the exam by forming study groups}.

      Reflexive jamak yang benar: **themselves**.

      - **Perbaikan:** {S: The students} {V: prepared} {O: themselves} {K: for the exam by forming study groups}.
      - **Arti:** Para mahasiswa mempersiapkan diri untuk ujian dengan membentuk kelompok belajar.
      - **Kosakata:** *prepare oneself* = mempersiapkan diri · *form* = membentuk · *study group* = kelompok belajar
    source: https://owl.purdue.edu/owl/general_writing/grammar/pronouns/reflexive_pronouns.html

---

# Pronoun

**Pronoun** (kata ganti) menggantikan noun supaya tidak diulang-ulang. Di BEPT, soal pronoun
hampir selalu muncul di Written Expression, dan jebakannya ada empat:

1. **Bentuknya salah posisi**: *Him and I went* (harus *He*), *between you and I* (harus *me*).
2. **Tidak cocok dengan noun-nya**: *The dolphin uses their ...* (harus *its*).
3. **its vs it's**, dan *your* vs *yours*.
4. **Subject dobel**: *The volcano it erupted*.

| Label | Di modul ini dipakai untuk |
|---|---|
| {S: S} | Subject |
| {V: V} | Verb |
| {O: O} | Object / pelengkap |
| {K: K} | Keterangan, termasuk preposition + pronoun |
| {C: C} | Connector |
| {X: X} | Bagian yang salah |

## Di BEPT muncul seperti ini

**Structure:**

> The honeybee communicates the location of food by performing a dance with ____ body.
>
> (A) their · (B) it · (C) its · (D) it's

{S: The honeybee} {V: communicates} … {K: with its body}.

*The honeybee* tunggal (hewan) → **(C) its**.

*Arti: Lebah madu menyampaikan lokasi makanan dengan melakukan tarian menggunakan tubuhnya.*

**Written Expression:**

> The *director* (A) asked *my colleague* (B) *and* (C) *I* (D) to present the report.

{S: The director} {V: asked} {O: my colleague and {X: I}} …

Object dari *asked* → *me*. Jawabannya **(D)**.

*Arti: Direktur meminta rekan kerjaku dan aku untuk mempresentasikan laporan.*

## Tabel bentuk pronoun

| Subject | Object | Possessive + noun | Possessive (berdiri sendiri) | Reflexive |
|---|---|---|---|---|
| I | me | my | mine | myself |
| you | you | your | yours | yourself / yourselves |
| he | him | his | his | himself |
| she | her | her | hers | herself |
| it | it | **its** | — | itself |
| we | us | our | ours | ourselves |
| they | them | their | theirs | themselves |

*Arti: aku · kamu · dia (lk) · dia (pr) · ia (benda/hewan) · kami · mereka.*

## Subject atau object?

| Posisi | Bentuk | Contoh |
|---|---|---|
| sebelum verb (subject) | **I, he, she, we, they** | **He** and his friend won. |
| setelah verb (object) | **me, him, her, us, them** | The teacher gave **them** a task. |
| setelah preposition | **me, him, her, us, them** | between you and **me** · to **him** |

> [!TIP]
> **Trik hapus.** Kalau ada dua orang (*my sister and ___*), hapus yang pertama lalu baca ulang:
> *~~My sister and~~ **I** am going* ✅ · *asked ~~my colleague and~~ **me*** ✅ · *~~Him~~ won* ❌

## Possessive: its vs it's, your vs yours

| ✅ | Arti | ❌ |
|---|---|---|
| The cat licked **its** paw. | miliknya | ~~it's paw~~ (it's = it is) |
| **It's** raining. | it is | ~~Its raining~~ |
| This book is **yours**. | milikmu (tanpa noun) | ~~your~~ |
| This is **your** book. | ... -mu (+ noun) | ~~yours book~~ |
| Is this pen **hers**? | miliknya | ~~her's~~ (possessive pronoun tanpa apostrof) |

## Cocokkan dengan noun yang diwakili

| Noun | Pronoun |
|---|---|
| benda / hewan tunggal (*the tree, the dolphin, the company, the government*) | **it / its** |
| jamak (*the students, coral polyps*) | **they / their** |
| *each country, every nation* | **its** |

> [!WARNING]
> Organisasi (*the company, the government, the university, the committee*) di BEPT diperlakukan
> **tunggal** → *its*, bukan *their*.

## Reflexive

- Subject dan object **sama orangnya**: *She taught **herself***.
- **by + reflexive** = sendiri, tanpa bantuan: *by **themselves***.
- Penegasan: *The manager **herself** answered*.
- ❌ *hisself, theirselves, ourself* → ✅ *himself, themselves, ourselves*

## Subject dobel & kata ganti that / those

| ❌ Salah | ✅ Benar |
|---|---|
| My father **he** works in a bank. | My father works in a bank. |
| The traders who came ... **they** brought spices. | The traders who came ... brought spices. |
| The salaries ... than **that** of doctors. | ... than **those** of doctors. (jamak) |
| The weather ... than **it** in Jakarta. | ... than **that** in Jakarta. (tunggal) |

## Alur mengerjakan soal

```mermaid
flowchart TD
  A["Pronoun digarisbawahi"] --> B{"Posisinya?"}
  B -->|subject| C["I / he / she / we / they"]
  B -->|setelah verb / preposition| D["me / him / her / us / them"]
  B -->|sebelum noun| E["my / its / their"]
  B -->|tanpa noun| F["mine / yours / hers / theirs"]
  C --> G{"Cocok dengan noun yang diwakili?"}
  D --> G
  E --> G
  G -->|tidak| H["Itu kesalahannya: its vs their, he vs they"]
  G -->|ya| I{"Subject sudah ada sebelumnya?"}
  I -->|ya| J["Pronoun dobel: hapus"]
```

## Ringkasan satu layar

| Cek | Aturan |
|---|---|
| Subject | I, he, she, we, they (sebelum verb) |
| Object | me, him, her, us, them (setelah verb / preposition) |
| Dua orang | trik hapus: *my sister and I* · *between you and me* |
| its / it's | its = miliknya · it's = it is |
| + noun / tanpa noun | your book · yours |
| Possessive pronoun | tanpa apostrof: hers, theirs, its |
| Cocok | benda/hewan/organisasi tunggal → it/its · jamak → they/their |
| Reflexive | themselves (bukan theirselves) · himself (bukan hisself) |
| Dobel | *My father he* ❌ |
| Pengganti | that (tunggal) · those (jamak) |
