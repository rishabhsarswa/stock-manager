#!/bin/bash

mkdir -p "export"

cd stock

php bill.php > ../export/bills.html
php stock.php > ../export/stock.html

cd ..




echo "Loading data into Git ... "


#git remote set-url origin https://rishabhsarswa:TOKEN@github.com/rishabhsarswa/stock-manager.git


git add .
git commit -m "mark update auto $@"
git push origin main
