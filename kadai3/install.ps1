# install.ps1 - Создание структуры проекта интеграции с amoCRM

# Создаем директории
Write-Host "Создание структуры проекта..." -ForegroundColor Green

$directories = @(
    "config",
    "controllers", 
    "models",
    "utils",
    "logs",
    "web",
    "storage"
)

foreach ($dir in $directories) {
    if (!(Test-Path $dir)) {
        New-Item -ItemType Directory -Path $dir -Force
        Write-Host "Создана директория: $dir" -ForegroundColor Yellow
    }
}
