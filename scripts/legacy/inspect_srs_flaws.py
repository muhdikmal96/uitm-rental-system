import re

with open('docs/SRS/SRS.md', 'r', encoding='utf-8') as f:
    text = f.read()

# Separate Section 3.2
m_s32 = re.search(r'(# 3\.2\s+USE CASE DESCRIPTION|### 3\.2\s+USE CASE DESCRIPTION).*?(?=\n# 4|\n--- \n# 4|\Z)', text, re.DOTALL)
if not m_s32:
    # try other pattern
    m_s32 = re.search(r'3\.2\s+USE CASE DESCRIPTION.*?(?=\n# 4|\Z)', text, re.DOTALL)

s32_text = m_s32.group(0) if m_s32 else text

# 1. Find occurrences of "database" in Section 3.2
db_matches = list(re.finditer(r'\bdatabase\b', s32_text, re.IGNORECASE))
print(f'Total "database" in Section 3.2: {len(db_matches)}')
for m in db_matches[:10]:
    start = max(0, m.start() - 30)
    end = min(len(s32_text), m.end() + 30)
    print('  ...', s32_text[start:end].replace('\n', ' '), '...')

# 2. Find occurrences of standalone "Admin" (not "URHP Admin") in Section 3.2
admin_matches = list(re.finditer(r'(?<!URHP\s)\bAdmin\b', s32_text))
print(f'\nTotal standalone "Admin" in Section 3.2: {len(admin_matches)}')
for m in admin_matches[:10]:
    start = max(0, m.start() - 30)
    end = min(len(s32_text), m.end() + 30)
    print('  ...', s32_text[start:end].replace('\n', ' '), '...')

# 3. Find accidental duplicated words
dup_matches = re.findall(r'\b([A-Za-z]+)\s+\1\b', text, re.IGNORECASE)
print(f'\nDuplicate words in text: {set(dup_matches)}')
for d in set(dup_matches):
    for m in re.finditer(rf'\b{d}\s+{d}\b', text, re.IGNORECASE):
        start = max(0, m.start() - 25)
        end = min(len(text), m.end() + 25)
        print(f'  "{d} {d}": ...{text[start:end].replace(chr(10), " ")}...')
