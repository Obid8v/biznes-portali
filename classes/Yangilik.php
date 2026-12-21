<?php
declare(strict_types=1);

require_once __DIR__ . '/../inc/baza.php';

class Yangilik
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? bazaUlanish();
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
            'sarlavha'   => trim($data['sarlavha']),
            'kategoriya' => trim($data['kategoriya']),
            'muallif'    => trim($data['muallif']),
            'qisqa_matn' => trim($data['qisqa_matn']),
            'matn'       => trim($data['matn']),
            'holat'      => $data['holat'] === 'qoralama' ? 'qoralama' : 'chop_etilgan',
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
            'sarlavha'   => trim($data['sarlavha']),
            'kategoriya' => trim($data['kategoriya']),
            'muallif'    => trim($data['muallif']),
            'qisqa_matn' => trim($data['qisqa_matn']),
            'matn'       => trim($data['matn']),
            'holat'      => $data['holat'] === 'qoralama' ? 'qoralama' : 'chop_etilgan',
        ]);
    }

    /** Maqolani o‘chirish */
    public function ochirish(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM biznes_yangiliklari WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}