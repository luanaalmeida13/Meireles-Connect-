@echo off
title Meireles Connect - IA

cd /d "%~dp0"

echo.
echo      INICIAR SERVICO DE IA
echo.

REM Usa o Python portatil incluido no projeto (pasta python\)
REM Nao precisa de Python nem Anaconda instalados no PC.

if not exist "python\python.exe" (
    echo ERRO: nao foi encontrada a pasta python\ com o Python portatil.
    echo Verifica se a pasta AI\python foi copiada junto com o projeto.
    pause
    exit /b 1
)

echo A iniciar servidor FastAPI...
echo.

"python\python.exe" -m uvicorn api:app --host 127.0.0.1 --port 8000

pause
