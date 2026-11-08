<?php

function e(string $valor): string
{
    return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8');
}

function statusClassSala(string $status): string
{
    switch ($status) {
        case 'Ativo':
            return 'status verde';
        case 'Inativo':
            return 'status vermelho';
        case 'Manutenção':
            return 'status amarelo';
        case 'Ocupado':
            return 'status cinza';
        default:
            return '';
    }
}

function statusClassAgenda(string $status): array
{
    switch ($status) {
        case 'Agendado':
            return [
                'class' => 'status verde',
                'icon' => 'fa-regular fa-calendar-check verde'
            ];
        case 'Cancelado':
            return [
                'class' => 'status vermelho',
                'icon' => 'fa-regular fa-circle-xmark vermelho'
            ];
        case 'Em andamento':
            return [
                'class' => 'status amarelo',
                'icon' => 'fa-regular fa-clock amarelo'
            ];
        case 'Concluido':
            return [
                'class' => 'status cinza',
                'icon' => 'fa-regular fa-circle-check cinza'
            ];
        default:
            return [
                'class' => '',
                'icon' => 'status'
            ];;
    }
}
