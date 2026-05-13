<?php
function inviaEmailBenvenuto(string $email, string $nome): bool {
    $oggetto = 'Benvenuto nella piattaforma di volontariato!';
    $corpo   = "Ciao $nome,\n\n";
    $corpo  .= "Grazie per esserti registrato!\n";
    $corpo  .= "Ora puoi sostenere progetti di volontariato.\n\n";
    $corpo  .= "-- Team Volontariato";

    $headers  = "From: noreply@volontariato.it\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    return mail($email, $oggetto, $corpo, $headers);
}