<?php

require_once __DIR__ . "/conexao.php";

$sql_up_stats = "
    UPDATE agenda
    SET status = CASE
        WHEN NOW() < data_ini THEN 'Agendado'
        WHEN NOW() >= data_fim THEN 'Concluido'
        ELSE 'Em andamento'
    END
    WHERE status <> 'Cancelado'
";

$conn->query($sql_up_stats);
