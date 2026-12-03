from PIL import Image

img = Image.open(r"C:\Users\rauna\.gemini\antigravity\brain\9512e111-e168-4e97-bc00-fbe24c979f31\.user_uploaded\media_1792100985980_f2768d69.png")
w, h = img.size

# Let's crop the bottom half of the entire right side (table + quote card together)
bottom_crop = img.crop((int(w * 0.17), int(h * 0.45), w, int(h * 0.98)))
bottom_crop.save(r"C:\Users\rauna\.gemini\antigravity\brain\9512e111-e168-4e97-bc00-fbe24c979f31\scratch\both_cards.png")
print("Saved both_cards.png:", bottom_crop.size)
