<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Portuguese (Brazil) language strings.
 *
 * @package     tool_musudo
 * @copyright   2026 Anderson Blaine
 * @license     http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['contextid'] = 'ID do contexto';
$string['error_mfadisabled'] = 'O MFA é obrigatório, mas o plugin de MFA está desativado; entre em contato com o administrador.';
$string['error_sudo_start'] = 'Não foi possível iniciar a sessão privilegiada.';
$string['event_sudo_ended'] = 'Sessão privilegiada encerrada';
$string['event_sudo_started'] = 'Sessão privilegiada iniciada';
$string['event_sudoer_created'] = 'Usuário privilegiado adicionado';
$string['event_sudoer_deleted'] = 'Usuário privilegiado removido';
$string['event_sudoer_updated'] = 'Usuário privilegiado atualizado';
$string['maxduration'] = 'Duração máxima da sessão privilegiada';
$string['maxduration_desc'] = 'As sessões privilegiadas terminam automaticamente após este tempo, e as alterações também se aplicam às sessões ativas. Zero significa sem limite.';
$string['mfarequired'] = 'MFA obrigatório';
$string['musudo:view'] = 'Ver usuários privilegiados';
$string['pluginname'] = 'Sessões privilegiadas (sudo)';
$string['privacy:metadata:tool_musudo_sudoer:mfarequired'] = 'MFA obrigatório';
$string['privacy:metadata:tool_musudo_sudoer:note'] = 'Observação';
$string['privacy:metadata:tool_musudo_sudoer:privilegesjson'] = 'JSON de privilégios';
$string['privacy:metadata:tool_musudo_sudoer:tableexplanation'] = 'Lista de usuários privilegiados';
$string['privacy:metadata:tool_musudo_sudoer:timecreated'] = 'Data de criação';
$string['privacy:metadata:tool_musudo_sudoer:userid'] = 'Usuário privilegiado';
$string['privilege_delete'] = 'Excluir privilégio {no}';
$string['privilege_details'] = '{$a->role} em {$a->context}';
$string['privilege_heading'] = 'Privilégio {no}';
$string['privilege_more'] = 'Adicionar privilégio';
$string['privileges'] = 'Privilégios';
$string['settings'] = 'Configurações das sessões privilegiadas';
$string['sudo_end'] = 'Encerrar sessão privilegiada';
$string['sudo_end_expiry'] = 'Encerrar sessão privilegiada (termina às {$a})';
$string['sudo_ended'] = 'A sessão privilegiada foi encerrada.';
$string['sudo_ended_expired'] = 'A sessão privilegiada terminou porque atingiu a duração máxima; inicie-a novamente se necessário.';
$string['sudo_ended_mfa'] = 'A sessão privilegiada terminou porque agora exige verificação de MFA; inicie-a novamente se necessário.';
$string['sudo_ended_removed'] = 'A sessão privilegiada terminou porque seus privilégios foram removidos.';
$string['sudo_ended_switched'] = 'A sessão privilegiada terminou porque você trocou de papel em um contexto privilegiado.';
$string['sudo_expiry'] = 'Ela termina automaticamente às {$a}.';
$string['sudo_maxduration'] = 'A sessão privilegiada termina automaticamente após {$a}.';
$string['sudo_start'] = 'Iniciar sessão privilegiada';
$string['sudo_started'] = 'A sessão privilegiada foi iniciada.';
$string['sudoer'] = 'Usuário privilegiado';
$string['sudoer_create'] = 'Adicionar usuário privilegiado';
$string['sudoer_delete'] = 'Remover usuário privilegiado';
$string['sudoer_note'] = 'Observação';
$string['sudoer_update'] = 'Atualizar usuário privilegiado';
$string['sudoers'] = 'Usuários privilegiados';
$string['tenant'] = 'Tenant';
$string['warning_mfadisabled'] = 'Alguns usuários privilegiados exigem MFA, mas o <a href="{$a}">plugin de MFA</a> está desativado. Eles não podem iniciar sessões privilegiadas.';
