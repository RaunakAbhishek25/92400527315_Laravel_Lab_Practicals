import re

with open(r'D:\laragon\www\gardencare\scratch\rendered_dashboard.html', 'r', encoding='utf-8') as f:
    content = f.read()

# Find each tr in tbody
tbody = re.search(r'<tbody>(.*?)</tbody>', content, re.DOTALL)
if tbody:
    trs = re.findall(r'<tr>(.*?)</tr>', tbody.group(1), re.DOTALL)
    print(f"Total rows found: {len(trs)}")
    for i, tr in enumerate(trs):
        tds = re.findall(r'<td[^>]*>(.*?)</td>', tr, re.DOTALL)
        clean_tds = [re.sub(r'<[^>]+>', '', td).strip() for td in tds]
        img_match = re.search(r'<img[^>]+src=["\']([^"\']+)["\']', tr)
        img = img_match.group(1)[:45] if img_match else 'NO IMG'
        print(f"Row {i+1}:", clean_tds[:6], f"Img: {img}")
else:
    print("No tbody found")

stat_labels = re.findall(r'<div class="stat-meta-label">([^<]+)</div>', content)
stat_values = re.findall(r'<div class="stat-meta-value">([^<]+)</div>', content)
stat_trends = re.findall(r'<span>([^<]+(?:month|week))</span>', content)

print("\n--- Stat Cards ---")
for l, v, t in zip(stat_labels, stat_values, stat_trends):
    print(f"{l}: {v.strip()} ({t.strip()})")
