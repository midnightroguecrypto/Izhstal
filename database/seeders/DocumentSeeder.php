<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Document;

class DocumentSeeder extends Seeder
{
    public function run(): void
    {
        $docs = [
             
            [
                'title' => 'Положение о порядке предоставления платных услуг, являющихся иными видами деятельности АУ УР "ЛД "Ижсталь"',
                'category' => 'Платные услуги',
                'subcategory' => null,
                'file_path' => 'documents/platnye-uslugi.pdf',
                'updated_at_custom' => '2026-09-12'
            ],
            [
                'title' => 'Перечень платных услуг с 07.09.2026 г.',
                'category' => 'Платные услуги',
                'subcategory' => null,
                'file_path' => 'documents/perechen-uslug.pdf',
                'updated_at_custom' => '2026-09-07'
            ],
            [
                'title' => 'Политика в отношении обработки персональных данных в автономном учреждении Удмуртской Республики "Ледовый дворец "Ижсталь"',
                'category' => 'Политика конфиденциальности',
                'subcategory' => null,
                'file_path' => 'documents/politika.pdf',
                'updated_at_custom' => '2026-06-21'
            ],
            [
                'title' => 'Устав автономного учреждения Удмуртской Республики "Ледовый дворец "Ижсталь"',
                'category' => 'Устав и изменения',
                'subcategory' => null,
                'file_path' => 'documents/ustav.pdf',
                'updated_at_custom' => '2026-09-12'
            ],
            [
                'title' => 'Изменения в Устав',
                'category' => 'Устав и изменения',
                'subcategory' => null,
                'file_path' => 'documents/izmeneniya-ustav.pdf',
                'updated_at_custom' => '2026-09-12'
            ],
            [
                'title' => 'Положение о Комиссии по против коррупции',
                'category' => 'Антикоррупционная политика',
                'subcategory' => null,
                'file_path' => 'documents/polozhenie-komissiya.pdf',
                'updated_at_custom' => '2026-03-28'
            ],
            [
                'title' => 'Антикоррупционная политика',
                'category' => 'Антикоррупционная политика',
                'subcategory' => null,
                'file_path' => 'documents/antikorrupciya.pdf',
                'updated_at_custom' => '2026-03-28'
            ],
            [
                'title' => 'Кодекс этики и служебного поведения работников АУ УР ЛД Ижсталь',
                'category' => 'Кодекс этики',
                'subcategory' => null,
                'file_path' => 'documents/kodeks.pdf',
                'updated_at_custom' => '2026-02-10'
            ],
            [
                'title' => 'Правила нахождения на спортивных объектах АУ УР ЛД Ижсталь',
                'category' => 'Правила поведения',
                'subcategory' => null,
                'file_path' => 'documents/pravila-nahozhdeniya.pdf',
                'updated_at_custom' => '2026-05-15'
            ],
            [
                'title' => 'Правила поведения зрителей при проведении массовых мероприятий',
                'category' => 'Правила поведения',
                'subcategory' => null,
                'file_path' => 'documents/pravila-zriteley.pdf',
                'updated_at_custom' => '2026-05-15'
            ],
            [
                'title' => 'Порядок бесплатного посещения участниками СВО и членами семьи спорт. площадок',
                'category' => 'Правила поведения',
                'subcategory' => null,
                'file_path' => 'documents/poryadok-svo.pdf',
                'updated_at_custom' => '2026-01-15'
            ],  

             
            [
                'title' => 'Положение о специализированном структурном образовательном подразделении...',
                'category' => 'Документы школы фигурного катания',
                'subcategory' => 'Локальные акты',
                'file_path' => 'documents/school/polozhenie.pdf',
                'updated_at_custom' => '2024-01-01'
            ],
            [
                'title' => 'Приказ об утверждении федерального стандарта...',
                'category' => 'Документы школы фигурного катания',
                'subcategory' => 'Локальные акты',
                'file_path' => 'documents/school/prikaz.pdf',
                'updated_at_custom' => '2024-01-01'
            ],
            [
                'title' => 'Порядок приема, перевода, отчисления 2024',
                'category' => 'Документы школы фигурного катания',
                'subcategory' => 'Локальные акты',
                'file_path' => 'documents/school/poryadok.pdf',
                'updated_at_custom' => '2024-01-01'
            ],
            [
                'title' => 'Порядок учета мнения обучающихся, родителей',
                'category' => 'Документы школы фигурного катания',
                'subcategory' => 'Локальные акты',
                'file_path' => 'documents/school/uchet.pdf',
                'updated_at_custom' => '2024-01-01'
            ],
            [
                'title' => 'Порядок присвоения юношеских разрядов',
                'category' => 'Документы школы фигурного катания',
                'subcategory' => 'Локальные акты',
                'file_path' => 'documents/school/razryady.pdf',
                'updated_at_custom' => '2024-01-01'
            ],
            [
                'title' => 'Дополнительная образовательная программа...',
                'category' => 'Документы школы фигурного катания',
                'subcategory' => 'Образовательный процесс',
                'file_path' => 'documents/school/programma.pdf',
                'updated_at_custom' => '2024-01-01'
            ],
            [
                'title' => 'Бланк для заявления на зачисление и СОПД 2024',
                'category' => 'Документы школы фигурного катания',
                'subcategory' => 'Образовательный процесс',
                'file_path' => 'documents/school/blank.pdf',
                'updated_at_custom' => '2024-01-01'
            ],
            [
                'title' => 'Нормативы общей физической и специальной подготовки...',
                'category' => 'Документы школы фигурного катания',
                'subcategory' => 'Образовательный процесс',
                'file_path' => 'documents/school/normativy.pdf',
                'updated_at_custom' => '2024-01-01'
            ],
            [
                'title' => 'План финансово-хозяйственной деятельности на 2024 г.',
                'category' => 'Документы школы фигурного катания',
                'subcategory' => 'Финансы и лицензии',
                'file_path' => 'documents/school/plan.pdf',
                'updated_at_custom' => '2024-01-01'
            ],
            [
                'title' => 'Выписка из реестра лицензий...',
                'category' => 'Документы школы фигурного катания',
                'subcategory' => 'Финансы и лицензии',
                'file_path' => 'documents/school/vypiska.pdf',
                'updated_at_custom' => '2024-01-01'
            ],
            [
                'title' => 'Лицензия на медицинскую деятельность',
                'category' => 'Документы школы фигурного катания',
                'subcategory' => 'Финансы и лицензии',
                'file_path' => 'documents/school/licenziya.pdf',
                'updated_at_custom' => '2024-01-01'
            ],
            [
                'title' => 'Положения о летнем лагере',
                'category' => 'Документы школы фигурного катания',
                'subcategory' => 'Летний лагерь',
                'file_path' => 'documents/school/lager.pdf',
                'updated_at_custom' => '2024-01-01'
            ],
            [
                'title' => 'Тренерский состав школы фигурного катания.pdf',
                'category' => 'Документы школы фигурного катания',
                'subcategory' => 'Тренеры',
                'file_path' => 'documents/school/trenery.pdf',
                'updated_at_custom' => '2024-01-01'
            ],
        ];

        foreach ($docs as $doc) {
            Document::create($doc);
        }
    }
}