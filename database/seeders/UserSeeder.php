<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            User::updateOrCreate(
                ['email' => 'test1@example.com' ,],
                [
                'name' => 'test1', 
                'tel' => '111111111',                
                'password' => 'test1@example.com',
                ]
                );

            User::updateOrCreate(
                ['email' => 'test2@example.com' ,],
                [
                'name' => 'test2', 
                'tel' => '222222222',                
                'password' => 'test2@example.com',
                ]
                );

           $names = [
                '佐藤 陽介','佐藤 美咲','佐藤 健太','鈴木 彩花','鈴木 大輔','鈴木 優奈','高橋 拓海',
                '高橋 結衣','高橋 直樹','田中 菜々子','田中 翔太','田中 沙織','伊藤 亮介','伊藤 遥',
                '渡辺 悠人','渡辺 葵','山本 蓮','山本 莉子','中村 颯太','中村 美優','小林 海斗',
                '小林 杏奈','加藤 陸','加藤 芽依','吉田 隆太','吉田 舞','山田 真也','山田 栞',
                '松本 慎太郎','松本 明日香','井上 優斗','井上 ほのか','木村 達也','木村 奈央',
                '林 駿介','林 愛美','清水 裕也','清水 桃花','山崎 翼','山崎 琴音','池田 大樹',
                '池田 紗耶','橋本 圭介','橋本 優花','石川 涼平','石川 彩音','前田 航平','前田 瑞希',
           ];
           $givenNames = [            
                'yosuke','misaki','kenta','ayaka','daisuke','yuna','takumi',
                'yui','naoki','nanako','shota','saori','ryosuke','haruka',
                'haruto','aoi','ren','riko','sota','miyu','kaito',
                'anna','riku','mei','ryuta','mai','shinya','shiori',
                'shintaro','asuka','yuto','honoka','tatsuya','nao',
                'shunsuke','manami','yuya','momoka','tsubasa','kotone','daiki',
                'saya','keisuke','yuka','ryohei','ayane','kohei','mizuki',
           ];

           for($i = 0; $i < count($names); $i++){
            if($i < 10){
                $tel = '00'.$i.'000000';
            }else{
                $tel ='0'.$i.'000000';
            }
            $email = $givenNames[$i].'@example.com';
            $password = $givenNames[$i].'@example.com';
            User::updateOrCreate(
                ['email' => $email,],
                [
                'name' => $names[$i],
                'tel' => $tel,
                'password' => $password,
                ]
            );
           }
           
    }
}
