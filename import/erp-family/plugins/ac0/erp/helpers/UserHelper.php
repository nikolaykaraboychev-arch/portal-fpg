<?php namespace Ac0\Erp\Helpers;

use Backend\Models\User;
use DB;

class UserHelper
{
    private static string $RECURSIVE_IDS = "with recursive cte (id, parent_id) as (select id,
                                              parent_%s_id
                                       from backend_users
                                       where id = :id
                                       union all
                                       select p.id,
                                              p.parent_%s_id
                                       from backend_users p
                                                inner join cte
                                                           on p.id = cte.parent_id)
select cte.parent_id
from cte;";

    public static function getCommissionUsers(int $userId, string $sector): array
    {
        $query = DB::select(DB::raw(sprintf(UserHelper::$RECURSIVE_IDS, $sector, $sector)), ['id' => $userId]);
        $ids = array_filter(array_map(function ($item) {
            return $item->parent_id;
        }, $query));
        $ids[] = $userId;

        $users = [];
        $result = User::with('level_' . $sector)->findMany($ids)->all();
        /** @var User $user */
        foreach ($result as $user) {
            $users[$user->id] = $user;
        }

        return $users;
    }

}
