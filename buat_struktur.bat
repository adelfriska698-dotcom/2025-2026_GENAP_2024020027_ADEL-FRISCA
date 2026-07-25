@echo off

echo Membuat struktur folder...

mkdir config
mkdir includes
mkdir css
mkdir js
mkdir images
mkdir images\banner
mkdir images\berita
mkdir images\galeri
mkdir images\logo
mkdir images\rektor
mkdir uploads
mkdir database

echo Membuat file...

type nul > index.php
type nul > about.php
type nul > prodi.php
type nul > berita.php
type nul > galeri.php
type nul > kontak.php
type nul > pendaftaran.php

type nul > config\koneksi.php

type nul > includes\header.php
type nul > includes\navbar.php
type nul > includes\footer.php

type nul > css\style.css

type nul > js\script.js
type nul > js\jquery.min.js

type nul > database\kampus.sql

echo.
echo ======================================
echo Struktur folder berhasil dibuat!
echo ======================================
pause