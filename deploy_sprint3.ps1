$ftp_host = 'ftp://kayakhocam.com'
$ftp_user = 'kayakh'
$ftp_pass = 'Ky3!dEfDx'
$cred = [System.Net.NetworkCredential]::new($ftp_user, $ftp_pass)

function Upload-File {
    param([string]$localPath, [string]$remotePath)
    $uri = [System.Uri]($ftp_host + $remotePath)
    $req = [System.Net.FtpWebRequest]::Create($uri)
    $req.Credentials = $cred
    $req.Method = [System.Net.WebRequestMethods+Ftp]::UploadFile
    $req.UseBinary = $true; $req.KeepAlive = $false
    $content = [System.IO.File]::ReadAllBytes($localPath)
    $req.ContentLength = $content.Length
    $stream = $req.GetRequestStream()
    $stream.Write($content, 0, $content.Length)
    $stream.Close()
    try { $resp = $req.GetResponse(); Write-Host "OK: $remotePath"; $resp.Close() }
    catch { Write-Host "ERR: $remotePath - $_" }
}

function Make-Dir {
    param([string]$remotePath)
    $uri = [System.Uri]($ftp_host + $remotePath)
    $req = [System.Net.FtpWebRequest]::Create($uri)
    $req.Credentials = $cred
    $req.Method = [System.Net.WebRequestMethods+Ftp]::MakeDirectory
    try { $resp = $req.GetResponse(); $resp.Close() } catch {}
}

Write-Host "--- Sprint 3: Match API + Booking Quiz v2 ---"
Make-Dir '/public_html/api/v1/match'
Upload-File "api\v1\match\MatchController.php"          '/public_html/api/v1/match/MatchController.php'
Upload-File "api\middleware\router.php"                  '/public_html/api/middleware/router.php'
Upload-File "api\database\instructor_match_schema.sql"   '/public_html/api/database/instructor_match_schema.sql'
Upload-File "public\booking.php"                        '/public_html/public/booking.php'
Write-Host ""
Write-Host "=== SPRINT 3 DEPLOY TAMAMLANDI ==="
