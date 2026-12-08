---
format: 1
id: choice-module
course:
  slug: test-english
  title: Test English
title: Choice Module
summary: Fixture module with multiple-choice questions.
order: 1
version: 1
status: verified
updated: '2026-12-08'
quiz:
  A: 2
  B: 1
objectives:
  - id: agreement
    text: Subject-verb agreement
sources:
  - title: British Council — Subject-verb agreement
    url: https://learnenglish.britishcouncil.org/grammar
questions:
  - id: a01
    tier: A
    type: choice
    objective: agreement
    prompt: The list of items ____ on the desk.
    choices: ['are', 'is', 'were', 'be']
    answer: B
    explanation: Subjeknya *the list* (tunggal).
    source: https://learnenglish.britishcouncil.org/grammar
  - id: a02
    tier: A
    type: choice
    style: error
    objective: agreement
    prompt: The [[professors]] in the department [[has]] published [[several]] [[papers]].
    answer: B
    explanation: '*professors* jamak, jadi verb-nya *have*.'
    source: https://learnenglish.britishcouncil.org/grammar
  - id: b01
    tier: B
    type: choice
    objective: agreement
    prompt: Neither the students nor the teacher ____ ready.
    choices: ['were', 'are', 'is', 'have been']
    answer: C
    tests:
      pass: ['c', 'C.']
      fail: ['A']
    source: https://learnenglish.britishcouncil.org/grammar
---

# Choice

Materi singkat.
