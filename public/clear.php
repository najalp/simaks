<?php
exec('php ../artisan route:clear');
exec('php ../artisan cache:clear');
exec('php ../artisan config:clear');
echo "Cleared.";
