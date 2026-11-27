#!/bin/bash
echo "Loading data into Git ... "


#git remote set-url origin https://rishabhsarswa:TOKEN@github.com/rishabhsarswa/stock-manager.git


git add .
git commit -m "mark update auto $@"
git push origin main
