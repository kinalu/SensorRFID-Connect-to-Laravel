    <?php

    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\RFIDController;

    // Route untuk RFID Sensor
    Route::post('/rfid/check', [RFIDController::class, 'checkUser']);
    Route::get('/rfid/data', [RFIDController::class, 'getData']);

