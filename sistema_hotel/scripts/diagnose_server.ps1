<#
  Script de diagnóstico para servidor web local (Windows PowerShell).
  Crea un informe en C:\temp\hotel_diag.txt
  Ejecutar como Administrador:
    powershell -ExecutionPolicy Bypass -File "c:\laragon\www\sistema_hotel\scripts\diagnose_server.ps1"
#>

$outfile = 'C:\temp\hotel_diag.txt'
New-Item -Path (Split-Path $outfile) -ItemType Directory -Force | Out-Null
Remove-Item -Path $outfile -ErrorAction SilentlyContinue

function Write-Report {
    param($text)
    $time = Get-Date -Format 'yyyy-MM-dd HH:mm:ss'
    $line = "[$time] $text"
    $line | Out-File -FilePath $outfile -Encoding utf8 -Append
    Write-Output $line
}

Write-Report "Inicio diagnóstico del servidor"

Write-Report "=== Procesos relevantes ==="
try { Get-Process | Where-Object { $_.ProcessName -match 'http' -or $_.ProcessName -match 'apache' -or $_.ProcessName -match 'nginx' -or $_.ProcessName -match 'php' } | Format-Table Id, ProcessName, CPU -AutoSize | Out-String | ForEach-Object { Write-Report $_ } } catch { Write-Report "No se pudieron listar procesos: $_" }

Write-Report "=== Puertos (netstat) ==="
try { & netstat -ano | Select-String ':80|:443' | ForEach-Object { Write-Report $_.ToString() } } catch { Write-Report "netstat falló: $_" }

Write-Report "=== Test-NetConnection 127.0.0.1:80 y 443 ==="
try { Test-NetConnection -ComputerName 127.0.0.1 -Port 80 | Out-String | ForEach-Object { Write-Report $_ } } catch { Write-Report "Test-NetConnection puerto 80 falló: $_" }
try { Test-NetConnection -ComputerName 127.0.0.1 -Port 443 | Out-String | ForEach-Object { Write-Report $_ } } catch { Write-Report "Test-NetConnection puerto 443 falló: $_" }

Write-Report "=== Peticiones HTTP (127.0.0.1) ==="
function Try-Request($url) {
    try {
        $r = Invoke-WebRequest -Uri $url -UseBasicParsing -TimeoutSec 10 -ErrorAction Stop
        Write-Report "REQUEST $url -> Status $($r.StatusCode) Length $($r.RawContent.Length)"
    } catch {
        Write-Report "REQUEST $url -> ERROR: $($_.Exception.Message)"
    }
}

Try-Request 'http://127.0.0.1/'
Try-Request 'http://localhost/'
Try-Request 'http://127.0.0.1/sistema_hotel/'
Try-Request 'http://127.0.0.1/sistema_hotel/index.php'

Write-Report "=== Comprobación de archivos del proyecto ==="
Try {
    $exists = Test-Path 'C:\laragon\www\sistema_hotel\index.php'
    Write-Report "index.php existe: $exists"
    if ($exists) {
        Get-ChildItem 'C:\laragon\www\sistema_hotel' | Select-Object Name,Length,Mode | Out-String | ForEach-Object { Write-Report $_ }
    } else {
        Write-Report "Ruta de proyecto no encontrada: C:\\laragon\\www\\sistema_hotel"
    }
} catch { Write-Report "Error comprobando archivos: $_" }

Write-Report "=== Logs de Apache/PHP comunes (últimas 200 líneas si existen) ==="
$logPaths = @(
    'C:\laragon\bin\apache',
    'C:\laragon\log',
    'C:\xampp\apache\logs',
    'C:\inetpub\logs',
    'C:\Program Files\Apache Software Foundation\Apache2.4\logs'
)

$found = $false
foreach ($p in $logPaths) {
    try {
        if (Test-Path $p) {
            Get-ChildItem -Path $p -Recurse -Filter error.log -ErrorAction SilentlyContinue | ForEach-Object {
                Write-Report "-- Archivo de log encontrado: $($_.FullName) --"
                Get-Content -Path $_.FullName -Tail 200 | ForEach-Object { Write-Report $_ }
                $found = $true
            }
        }
    } catch { }
}
if (-not $found) { Write-Report "No se encontraron logs de Apache en rutas comunes. Revisa Laragon -> Apache -> Error Log." }

Write-Report "=== Firewall: reglas inbound relacionadas ==="
try { Get-NetFirewallRule -Direction Inbound | Where-Object { $_.DisplayName -match 'http|Apache|IIS|World Wide Web' } | Select-Object DisplayName, Enabled, Profile | Out-String | ForEach-Object { Write-Report $_ } } catch { Write-Report "Get-NetFirewallRule falló o no disponible: $_" }

Write-Report "=== Servicio W3SVC (IIS) ==="
try { Get-Service W3SVC -ErrorAction SilentlyContinue | Out-String | ForEach-Object { Write-Report $_ } } catch { Write-Report "No se pudo consultar W3SVC: $_" }

Write-Report "=== Fin diagnóstico ==="

Write-Report "Informe guardado en $outfile"

# Mostrar contenido final
Get-Content -Path $outfile | Out-String
