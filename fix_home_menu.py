import os
folder = 'C:/xampp/htdocs/Libraryms'
for f in os.listdir(folder):
    if f.endswith('.php'):
        path = os.path.join(folder, f)
        with open(path, 'r', encoding='utf-8') as fh:
            c = fh.read()
        old = '<a href="/libraryms/index.php" class="btn btn-outline btn-sm">হোম</a>'
        new = '<a href="/libraryms/index.php">হোম</a>'
        c = c.replace(old, new)
        with open(path, 'w', encoding='utf-8') as fh:
            fh.write(c)
print('Done!')