<?php
declare(strict_types=1);

require_once __DIR__ . '/../inc/baza.php';

class Yangilik
{
    private PDO $pdo;

    public const RUXSAT_KATEGORIYALAR = [
        'Biznes',
        'Moliya',
        'Bo‘zor',
        'Texnologiya',
        'Eksport',
        'Iqtisodiyot',
    ];

    public const RUXSAT_HOLATLAR = [
        'chop_etilgan',
        'qoralama',
    ];

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? bazaUlanish();
    }

    /** Server tomonida ma'lumotlarni qat'iy tekshirish */
    public static function tekshir(array $data): array
    {
        $sarlavha   = trim((string) ($data['sarlavha'] ?? ''));
        $kategoriya = trim((string) ($data['kategoriya'] ?? ''));
        $muallif    = trim((string) ($data['muallif'] ?? ''));
        $qisqaMatn  = trim((string) ($data['qisqa_matn'] ?? ''));
        $matn       = trim((string) ($data['matn'] ?? ''));
        $holat      = trim((string) ($data['holat'] ?? ''));

        $xatolar = [];

        if ($sarlavha === '') {
            $xatolar[] = 'Sarlavhani kiriting.';
        } elseif (mb_strlen($sarlavha, 'UTF-8') < 3 || mb_strlen($sarlavha, 'UTF-8') > 200) {
            $xatolar[] = 'Sarlavha 3 dan 200 tagacha belgidan iborat bo‘lishi kerak.';
        }

        if (!in_array($kategoriya, self::RUXSAT_KATEGORIYALAR, true)) {
            $xatolar[] = 'Noto‘g‘ri kategoriya tanlandi.';
        } elseif (mb_strlen($kategoriya, 'UTF-8') > 80) {
            $xatolar[] = 'Kategoriya nomi 80 belgidan oshmasligi kerak.';
        }

        if ($muallif === '') {
            $xatolar[] = 'Muallif ismini kiriting.';
        } elseif (mb_strlen($muallif, 'UTF-8') < 2 || mb_strlen($muallif, 'UTF-8') > 120) {
            $xatolar[] = 'Muallif ismi 2 dan 120 tagacha belgidan iborat bo‘lishi kerak.';
        }

        if ($matn === '') {
            $xatolar[] = 'Asosiy matnni kiriting.';
        } elseif (mb_strlen($matn, 'UTF-8') < 10) {
            $xatolar[] = 'Asosiy matn kamida 10 ta belgidan iborat bo‘lishi kerak.';
        }

        if ($qisqaMatn === '') {
            $qisqaMatn = mb_substr($matn, 0, 160, 'UTF-8');
        } elseif (mb_strlen($qisqaMatn, 'UTF-8') > 400) {
            $xatolar[] = 'Qisqa matn 400 belgidan oshmasligi kerak.';
        }

        if (!in_array($holat, self::RUXSAT_HOLATLAR, true)) {
            $xatolar[] = 'Noto‘g‘ri holat tanlandi.';
        }

        return [
            'tozalangan' => [
                'sarlavha'   => $sarlavha,
                'kategoriya' => $kategoriya,
                'muallif'    => $muallif,
                'qisqa_matn' => $qisqaMatn,
                'matn'       => $matn,
                'holat'      => $holat,
            ],
            'xatolar' => $xatolar,
        ];
    }

    /** Barcha yangiliklarni olish (ixtiyoriy qidiruv bilan) */
    public function barchasi(string $qidiruv = ''): array
    {
        if ($qidiruv !== '') {
            $stmt = $this->pdo->prepare(
                'SELECT * FROM biznes_yangiliklari
                 WHERE sarlavha LIKE :q OR kategoriya LIKE :q OR muallif LIKE :q
                 ORDER BY yaratilgan_vaqt DESC, id DESC'
            );
            $stmt->execute(['q' => '%' . $qidiruv . '%']);
            return $stmt->fetchAll();
        }

        $stmt = $this->pdo->query(
            'SELECT * FROM biznes_yangiliklari ORDER BY yaratilgan_vaqt DESC, id DESC'
        );
        return $stmt->fetchAll();
    }

    /** Bitta maqolani ID bo‘yicha olish */
    public function topish(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM biznes_yangiliklari WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $natija = $stmt->fetch();
        return $natija ?: null;
    }

    /** Yangi maqola qo‘shish */
    public function qoshish(array $data): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO biznes_yangiliklari
                (sarlavha, kategoriya, muallif, qisqa_matn, matn, holat)
             VALUES
                (:sarlavha, :kategoriya, :muallif, :qisqa_matn, :matn, :holat)'
        );
        $stmt->execute([
            'sarlavha'   => $data['sarlavha'],
            'kategoriya' => $data['kategoriya'],
            'muallif'    => $data['muallif'],
            'qisqa_matn' => $data['qisqa_matn'],
            'matn'       => $data['matn'],
            'holat'      => $data['holat'],
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    /** Mavjud maqolani tahrirlash */
    public function yangilash(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE biznes_yangiliklari
             SET sarlavha = :sarlavha,
                 kategoriya = :kategoriya,
                 muallif = :muallif,
                 qisqa_matn = :qisqa_matn,
                 matn = :matn,
                 holat = :holat
             WHERE id = :id'
        );
        return $stmt->execute([
            'id'         => $id,
            'sarlavha'   => $data['sarlavha'],
            'kategoriya' => $data['kategoriya'],
            'muallif'    => $data['muallif'],
            'qisqa_matn' => $data['qisqa_matn'],
            'matn'       => $data['matn'],
            'holat'      => $data['holat'],
        ]);
    }

    /** Maqolani o‘chirish */
    public function ochirish(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM biznes_yangiliklari WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}