import time
import os

#looping        
#berulang-ulang
a = 10
b = 10

a = 10
for i in range (1, 11):
    print(" " *a + "🎂"*i)
    time.sleep(0.5)
    os.system("cls")
    a = a-1

    for i in range (1, 11):
         print(" " *a + "🎂"*i)
         a = a-1
         print("Happy Birthday!")

