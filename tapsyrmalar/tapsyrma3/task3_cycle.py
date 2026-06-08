# 3-TAPSYRMA. Python cikldary

qosyndy = 0
en_ulken = None
teris_sany = 0

for i in range(10):
    san = int(input("San engiz: "))

    qosyndy = qosyndy + san

    if en_ulken is None or san > en_ulken:
        en_ulken = san

    if san < 0:
        teris_sany = teris_sany + 1

print("Qosyndy:", qosyndy)
print("En ulken san:", en_ulken)
print("Teris sandar sany:", teris_sany)
