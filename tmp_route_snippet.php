Route::put('/classes/{id}/certificate-settings', [\App\Http\Controllers\DosenController::class,
'updateCertificateSettings'])->name('classes.certificate.update');