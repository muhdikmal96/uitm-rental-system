import re

with open('docs/SRS/SRS.md', 'r', encoding='utf-8') as f:
    content = f.read()

# 1. Fix line 298 old names
content = content.replace(
    '`UC009 Resubmit Rejected Listing` extending `UC007 Update Rental Listing`',
    '`UC009 Resubmit Listing` extending `UC007 Update Listing`'
)

# 2. Fix Section 5.1 database identifiers to clean domain language
sec51_old = (
    "* Core transactional entity schemas (room tenancy records, monthly rent records, and `rental_applications`) "
    "are normalized to **Third Normal Form (3NF)** by eliminating transitive foreign keys to remove data redundancy "
    "while supporting efficient join queries across properties, rooms, tenants, and applications; the co-dependency "
    "between `property_id` and `property_room_id` in `lifestyle_profiles` is an acknowledged domain dependency boundary."
)
sec51_new = (
    "* Core transactional entities (room tenancy allocations, monthly rent schedules, and rental applications) "
    "are normalized to **Third Normal Form (3NF)** by eliminating transitive dependencies to remove data redundancy "
    "while supporting efficient relational queries across properties, rooms, tenants, and applications; the contextual "
    "relationship between property and room references within lifestyle matching profiles reflects an intentional domain scoping boundary."
)
content = content.replace(sec51_old, sec51_new)

# 3. Standardize Table 3 actor names to 'URHP Admin'
t3_substitutions = [
    (r'(\|\s*\*\*2\*\*\s*\|\s*\*\*UC002\*\*\s*\|\s*View Profile\s*\|\s*)Student, Landlord, Admin(\s*\|)', r'\1Student, Landlord, URHP Admin\2'),
    (r'(\|\s*\*\*3\*\*\s*\|\s*\*\*UC003\*\*\s*\|\s*Update Profile\s*\|\s*)Student, Landlord, Admin(\s*\|)', r'\1Student, Landlord, URHP Admin\2'),
    (r'(\|\s*\*\*6\*\*\s*\|\s*\*\*UC006\*\*\s*\|\s*View Listings\s*\|\s*)Student, Landlord, Admin(\s*\|)', r'\1Student, Landlord, URHP Admin\2'),
    (r'(\|\s*\*\*8\*\*\s*\|\s*\*\*UC008\*\*\s*\|\s*Archive Listing\s*\|\s*)Landlord, Admin(\s*\|)', r'\1Landlord, URHP Admin\2'),
    (r'(\|\s*\*\*23\*\*\s*\|\s*\*\*UC023\*\*\s*\|\s*Send Message\s*\|\s*)Student, Landlord, Admin(\s*\|)', r'\1Student, Landlord, URHP Admin\2'),
    (r'(\|\s*\*\*24\*\*\s*\|\s*\*\*UC024\*\*\s*\|\s*Manage Notifications\s*\|\s*)Student, Landlord, Admin(\s*\|)', r'\1Student, Landlord, URHP Admin\2'),
]

for pat, repl in t3_substitutions:
    content = re.sub(pat, repl, content)

with open('docs/SRS/SRS.md', 'w', encoding='utf-8') as f:
    f.write(content)

print("docs/SRS/SRS.md linguistic and actor naming polish complete!")
