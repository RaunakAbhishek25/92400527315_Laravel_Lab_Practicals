from PIL import Image

img = Image.open(r"C:\Users\rauna\.gemini\antigravity\brain\9512e111-e168-4e97-bc00-fbe24c979f31\.user_uploaded\media_1792100985980_f2768d69.png")
w, h = img.size
print("Mockup dimensions:", w, h)

# Let's crop the table area
# Table is roughly x: 180 to 750, y: 460 to 860 in 1000x...
table_crop = img.crop((int(w * 0.17), int(h * 0.45), int(w * 0.74), int(h * 0.95)))
table_crop.save(r"C:\Users\rauna\.gemini\antigravity\brain\9512e111-e168-4e97-bc00-fbe24c979f31\scratch\table_crop.png")
print("Saved table_crop.png")

# Also crop the stat cards area
stat_crop = img.crop((int(w * 0.17), int(h * 0.30), int(w * 0.99), int(h * 0.48)))
stat_crop.save(r"C:\Users\rauna\.gemini\antigravity\brain\9512e111-e168-4e97-bc00-fbe24c979f31\scratch\stat_crop.png")
print("Saved stat_crop.png")

# Also crop the banner area
banner_crop = img.crop((int(w * 0.17), int(h * 0.12), int(w * 0.99), int(h * 0.31)))
banner_crop.save(r"C:\Users\rauna\.gemini\antigravity\brain\9512e111-e168-4e97-bc00-fbe24c979f31\scratch\banner_crop.png")
print("Saved banner_crop.png")

# Also crop the right quote card
quote_crop = img.crop((int(w * 0.74), int(h * 0.45), int(w * 0.99), int(h * 0.95)))
quote_crop.save(r"C:\Users\rauna\.gemini\antigravity\brain\9512e111-e168-4e97-bc00-fbe24c979f31\scratch\quote_crop.png")
print("Saved quote_crop.png")
