<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Group;
use App\Models\Message;
use App\Models\Conversation;

use Carbon\Carbon;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'John Deo',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
            'is_admin' => true
        ]);

        User::factory()->create([
            'name' => 'Jane Deo',
            'email' => 'jane@example.com',
            'password' => bcrypt('password')
        ]);

        User::factory(10)->create();

        for($i=0;$i<5;$i++){
            $group = Group::factory()->create([
                'owner_id'=> 1,
            ]);

            $users = User::inRandomOrder()->limit(rand(2,5))->pluck('id');

            $groupUserIds = array_unique([1,...$users]);
            // $groupUserIds = array_values(array_unique(array_merge([1], $users->toArray())));
            $group->users()->attach($groupUserIds);
        }

        Message::factory(100)->create();
        $messages = Message::whereNull('group_id')->orderBy('created_at')->get();
        $conversations = $messages->groupBy(function($message){
            return collect([$message->sender_id,$message->receiver_id])->sort()->implode('_');
        })->map(function($groupedMessages){
            return [
                'user_id1' => $groupedMessages->first()->sender_id,
                'user_id2' => $groupedMessages->first()->receiver_id,
                'last_message_id' => $groupedMessages->last()->id,
                'created_at'=> new Carbon(),
                'updated_at'=> new Carbon(),
            ];
        })->values();

        Conversation::insertOrIgnore($conversations->toArray());
    }
}