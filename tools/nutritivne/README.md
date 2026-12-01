# Tablica kalorija (config/nutritivne.php)

Izvor: USDA FoodData Central, SR Legacy CSV (javna domena):
https://fdc.nal.usda.gov/fdc-datasets/FoodData_Central_sr_legacy_food_csv_2018-04.zip

1. Raspakiraj zip, u toj mapi pokreni `php build.php` (napravi ../all.tsv).
2. `lista.txt` = kategorija|hrvatski naziv|točan USDA opis. Dodaj ili promijeni redove.
3. `php match.php` provjeri da sve postoji; `php match.php out ../../config/nutritivne.php` generira config.
