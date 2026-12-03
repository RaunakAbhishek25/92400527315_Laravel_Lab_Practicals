from PIL import Image
import os

img = Image.open(r"C:\Users\rauna\.gemini\antigravity\brain\9512e111-e168-4e97-bc00-fbe24c979f31\.user_uploaded\media_1792100985980_f2768d69.png")
w, h = img.size
print("Original dimensions:", w, h)

# Let's crop the exact garden photo in the right card
# Right card photo in 1024x608
# x is approx from 768 to 996, y is approx from 292 to 430
# Let's find exact coordinates
photo_crop = img.crop((770, 292, 996, 432))

os.makedirs(r"D:\laragon\www\gardencare\public\images", exist_ok=True)
photo_crop.save(r"D:\laragon\www\gardencare\public\images\quote-garden.png")
photo_crop.save(r"C:\Users\rauna\.gemini\antigravity\brain\9512e111-e168-4e97-bc00-fbe24c979f31\scratch\quote-garden.png")

print("Saved exact quote-garden.png:", photo_crop.size)
