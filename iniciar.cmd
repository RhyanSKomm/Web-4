@echo off
setlocal
for %%I in ("%~dp0.") do cd /d "%%~sI"
echo Abra http://127.0.0.1:8000 no navegador.
echo Mantenha esta janela aberta enquanto usar o sistema.
"..\..\php84\php.exe" artisan serve
pause
endlocal
