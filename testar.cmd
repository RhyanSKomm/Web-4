@echo off
setlocal
for %%I in ("%~dp0.") do cd /d "%%~sI"
"..\..\php84\php.exe" tests\verificar_fluxos.php
pause
endlocal
