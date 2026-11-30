import re

with open('docs/SRS/SRS.md', 'r', encoding='utf-8') as f:
    text = f.read()

# 1. Search for potential Malay/Indonesian words
malay_words = [
    'yang', 'untuk', 'dan', 'dari', 'daripada', 'kepada', 'dengan', 'ini', 'itu',
    'adalah', 'iaitu', 'sebagai', 'oleh', 'bagi', 'pada', 'dalam', 'antara',
    'tidak', 'bukan', 'boleh', 'dapat', 'akan', 'telah', 'sudah', 'sedang',
    'pilih', 'masuk', 'tekan', 'klik', 'hantar', 'semak', 'cipta', 'kemaskini',
    'padam', 'buang', 'lihat', 'papar', 'daftar', 'simpan', 'sah', 'pengguna'
]

found_malay = {}
for word in malay_words:
    matches = list(re.finditer(rf'\b{word}\b', text, re.IGNORECASE))
    if matches:
        contexts = []
        for m in matches:
            start = max(0, m.start() - 30)
            end = min(len(text), m.end() + 30)
            contexts.append(text[start:end].replace('\n', ' '))
        found_malay[word] = contexts[:3]

print('=== Malay Word Check ===')
if found_malay:
    for w, ctxs in found_malay.items():
        print(f'Found "{w}":')
        for c in ctxs:
            print('  ...', c, '...')
else:
    print('Zero Malay words found!')

# 2. Search for snake_case identifiers or code terms
# Look in Section 1, 2, 3 (exclude Appendix A which has code class diagrams)
sec123 = text.split('# Appendix A')[0] if '# Appendix A' in text else text

snake_case = re.findall(r'\b[a-z]+_[a-z]+(?:_[a-z]+)*\b', sec123)
benign = {'use_case', 'case_study', 'non_functional', 'real_time', 'single_sign', 'open_source', 'role_based'}
filtered_snake = [s for s in set(snake_case) if s not in benign]

print('\n=== Snake_case / Code identifiers Check in Sections 1-5 ===')
print(f'Total distinct snake_case found: {len(filtered_snake)}')
for s in sorted(filtered_snake):
    m = re.search(rf'\b{s}\b', sec123)
    ctx = sec123[max(0, m.start()-25):min(len(sec123), m.end()+25)].replace('\n', ' ') if m else ''
    print(f'  {s:<25} : ...{ctx}...')

# 3. Check for leftover backticks in Sections 1-5
backticks = re.findall(r'`([^`\n]+)`', sec123)
print(f'\n=== Backticks in Sections 1-5: {len(backticks)} ===')
for b in set(backticks):
    m = re.search(rf'`{re.escape(b)}`', sec123)
    ctx = sec123[max(0, m.start()-25):min(len(sec123), m.end()+25)].replace('\n', ' ') if m else ''
    print(f'  `{b}` in: ...{ctx}...')
