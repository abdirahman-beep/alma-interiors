@echo off
echo Starting Alma Interiors local database on port 3307...
start "" "C:\Program Files\MariaDB 12.3\bin\mariadbd.exe" --datadir="%~dp0mysql-data" --port=3307
echo Database started.
