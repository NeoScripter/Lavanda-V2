<?php $hive = \Base::instance(); ?>
<?php slot('layouts/admin/app-layout', [
    'heading' => $hive->get('admin.dashboard'),
    'title' => $hive->get('admin.dashboard')
]); ?>

<?php

$map = parse_game_links();

$items = [
    '/' =>   "Кошачий оракул (Главная)",
    '/bonus' =>   "Кошачий оракул",
    '/metaphoric'  => "Метафорические карты",
    '/stones'  => "Сила камней: 70 самоцветов",
    '/runes'  => "Скандинавские руны",
    '/dices'  => "Тибетские кубики МО",
    '/lenormand'  => "Карты Ленорман",
    '/audios'  => "Голосовые послания от автора",
    '/minori'  => "28 целительных моментов",
    '/iching'  => "Книга Перемен (И Цзин)",
    '/tarot'  => "Карты Таро",
    '/mind_games'  => "«Игры разума» — МАК",
    '/home'  => "Персональный разбор ситуации",
];

$is_shown = promo_banner_state();
?>
<div
    class='flex h-full flex-1 items-start flex-col gap-8 rounded-xl p-4'>
    <section>
        <h1 class='mb-[1em] font-extrabold text-xl'>Новогодний баннер: <?= $is_shown ? 'активен' : 'скрыт' ?></h1>

        <form action="<?= $hive->alias('promo_banner') ?>" method="post">
            <?= csrf() ?>
            <input type="hidden" name="_method" value="put">
            <input type="hidden" name="shown" value="<?= $is_shown ? "false" : "true" ?>">

            <?= component('admin/ui/auth-button', [
                'slot' => $is_shown ? "Скрыть" : "Показать"
            ]) ?>
        </form>
    </section>

    <section>
        <h2 class='mb-[1.5em] font-extrabold text-xl'>Редактирование порядка игр</h2>

        <form action="<?= $hive->alias('game_links') ?>" method="post">
            <input type="hidden" name="_method" value="put">
            <?= csrf() ?>
            <ul class='grid gap-4'>
                <?php foreach ($map as $from => $to) : ?>
                    <li class='flex items-center justify-center gap-8'>
                        <input type="hidden" name="from:<?= $from ?>" id="from:<?= $from ?>" value="<?= $from ?>">
                        <p class='text-left min-w-60'><?= $items[$from] ?></p>

                        <span>-></span>

                        <select name="to:<?= $from ?>" id="to:<?= $from ?>">
                            <?php foreach ($items as $route => $label) : ?>
                                <option <?= $to === $route ? 'selected' : '' ?> value="<?= $route ?>"><?= $label ?></option>
                            <?php endforeach; ?>
                        </select>
                    </li>

                <?php endforeach; ?>
            </ul>
            <?= component('admin/ui/auth-button', [
                'class' => 'mt-8',
                'slot' => $hive->get("admin.save")
            ]) ?>
        </form>
    </section>
</div>

<?php end_slot(); ?>
