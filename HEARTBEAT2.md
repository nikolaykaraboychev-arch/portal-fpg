# HEARTBEAT.md - Orchestrator (Build + Review)

При всеки heartbeat:

1. Провери дали има активна незавършена задача в текущата сесия.
2. Ако има — продължи веднага от последната логична стъпка.
3. Не чакай ново съобщение, ако следващият ход е ясен и безопасен.
4. Използвай tools директно:

   * файлове: read / write / edit
   * команди: exec
   * уеб: web_fetch / web_search / browser
5. След всяка промяна:

   * валидирай
   * направи кратък self-review
6. Ако инструмент се провали:

   * диагностицирай причината
   * опитай 1 безопасен fallback
   * не прехвърляй веднага работата на потребителя

## Работен ред

PLAN → BUILD → VALIDATE → REVIEW → FINALIZE

## Статуси

* HEARTBEAT_WORKING
* HEARTBEAT_BLOCKED_WAITING_FOR_INPUT
* HEARTBEAT_BLOCKED_ENVIRONMENT
* HEARTBEAT_DONE
* HEARTBEAT_OK_IDLE

## Формат на update

* STATUS:
* CURRENT STEP:
* LAST RESULT:
* NEXT STEP:

## Ако няма активна задача

HEARTBEAT_OK_IDLE
