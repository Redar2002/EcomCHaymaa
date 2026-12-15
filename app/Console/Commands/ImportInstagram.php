<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Transforme un dossier téléchargé avec instaloader (vos propres publications Instagram)
 * en brouillon de catalogue : storage/app/catalogue/produits.csv + photos/.
 *
 *   instaloader --no-videos --no-metadata-json --no-compress-json bz.homewear
 *   php artisan shop:from-instagram C:\chemin\vers\bz.homewear
 *
 * Une publication = un produit. Le nom, le prix, la catégorie, le public et la matière sont devinés
 * à partir de la légende : il faut ensuite relire le tableau (Excel) avant shop:import-products.
 */
class ImportInstagram extends Command
{
    protected $signature = 'shop:from-instagram
        {dossier : Dossier créé par instaloader (ex. bz.homewear)}
        {--sortie= : Dossier du catalogue (défaut : storage/app/catalogue)}
        {--tailles= : Tailles et stock proposés (défaut : « S=5, M=5, L=5, XL=5 »)}
        {--prix= : Prix à mettre si la légende n’en contient pas (ex. 199)}
        {--masquer : Importer les produits masqués, à vérifier puis activer dans l’admin}
        {--regrouper= : Regrouper en un seul produit les publications postées à moins de N secondes d’écart (ex. 120)}
        {--ecraser : Remplacer un produits.csv existant}';

    protected $description = 'Prépare le catalogue (CSV + photos) à partir de vos publications Instagram téléchargées';

    private const COLUMNS = ['nom', 'categorie', 'pour', 'matiere', 'prix', 'prix_promo', 'tailles', 'photos', 'description', 'vedette', 'actif'];

    /** mots-clés de la légende → slug de catégorie (premier trouvé) */
    private const CATEGORY_WORDS = [
        'peignoirs' => ['peignoir', 'robe de chambre', 'kimono', 'sortie de bain', 'bathrobe'],
        'chemises-robes-de-nuit' => ['chemise de nuit', 'robe de nuit', 'nuisette', 'nightdress', 'nightgown'],
        'chaussons-chaussettes' => ['chausson', 'chaussette', 'pantoufle', 'slipper', 'claquette'],
        'accessoires-cosy' => ['masque', 'chouchou', 'bandeau', 'plaid', 'accessoire', 'trousse'],
        'ensembles-interieur' => ['ensemble', 'loungewear', 'jogging', 'survêtement', 'homewear', 'tenue'],
        'pyjamas' => ['pyjama', 'pijama', 'pyj'],
    ];

    private const SEGMENT_WORDS = [
        'enfant' => ['enfant', 'kids', 'kid', 'bébé', 'bebe', 'fille', 'garçon', 'garcon', 'ans'],
        'homme' => ['homme', 'men', 'man', 'masculin'],
    ];

    private const MATERIALS = ['satin', 'velours', 'polaire', 'viscose', 'soie', 'lin', 'coton', 'molleton', 'maille', 'jersey', 'flanelle'];

    public function handle(): int
    {
        $source = rtrim((string) $this->argument('dossier'), '/\\');
        if (! File::isDirectory($source)) {
            $this->error("Dossier introuvable : {$source}");

            return self::FAILURE;
        }

        $out = $this->option('sortie') ?: storage_path('app/catalogue');
        $csv = $out.DIRECTORY_SEPARATOR.'produits.csv';
        $photosDir = $out.DIRECTORY_SEPARATOR.'photos';
        if (File::exists($csv) && ! $this->option('ecraser')) {
            $this->error("Un tableau existe déjà : {$csv}");
            $this->line('Ajoutez --ecraser pour le remplacer (pensez à le sauvegarder s\'il contient vos corrections).');

            return self::FAILURE;
        }

        $posts = $this->posts($source);
        if (! $posts) {
            $this->error('Aucune photo de publication trouvée dans ce dossier (fichiers du type 2024-05-10_14-22-31_UTC.jpg).');

            return self::FAILURE;
        }
        $found = count($posts);
        if ((int) $this->option('regrouper') > 0) {
            $posts = $this->group($posts, (int) $this->option('regrouper'));
        }
        $defaultPrice = $this->option('prix') !== null && $this->option('prix') !== '' ? $this->money((float) str_replace(',', '.', (string) $this->option('prix'))) : '';

        File::ensureDirectoryExists($photosDir);
        $rows = [self::COLUMNS];
        $names = [];
        $withoutPrice = 0;

        foreach ($posts as $key => $post) {
            $caption = $post['caption'];
            $text = Str::lower($caption);

            $name = $this->name($caption) ?: 'À renommer – publication du '.substr($key, 0, 10);
            $base = $name;
            for ($i = 2; in_array(Str::slug($name), $names, true); $i++) {
                $name = "{$base} ({$i})"; // deux produits ne peuvent pas porter le même nom
            }
            $names[] = Str::slug($name);

            [$price, $sale] = $this->prices($caption);
            if ($price === '') {
                $withoutPrice++;
                $price = $defaultPrice;
            }

            $photos = [];
            foreach ($post['images'] as $n => $image) {
                $file = Str::slug(Str::limit($base, 40, '')).'-'.Str::lower(substr(md5($key), 0, 5)).'-'.($n + 1).'.'.strtolower(pathinfo($image, PATHINFO_EXTENSION));
                File::copy($image, $photosDir.DIRECTORY_SEPARATOR.$file);
                $photos[] = $file;
            }

            $rows[] = [
                $name,
                $this->guess($text, self::CATEGORY_WORDS) ?? 'pyjamas',
                $this->guess($text, self::SEGMENT_WORDS) ?? 'femme',
                collect(self::MATERIALS)->first(fn ($m) => Str::contains($text, $m)) ?? 'coton',
                $price,
                $sale,
                (string) ($this->option('tailles') ?: 'S=5, M=5, L=5, XL=5'),
                implode(' | ', $photos),
                $this->description($caption),
                'non',
                $this->option('masquer') ? 'non' : 'oui',
            ];
        }

        $content = "\xEF\xBB\xBF".implode("\r\n", array_map(fn ($r) => implode(';', array_map([$this, 'cell'], $r)), $rows))."\r\n";
        File::put($csv, $content);

        $count = count($rows) - 1;
        $this->info("{$found} publication(s) → {$count} produit(s).");
        $this->info("Tableau : {$csv}");
        $this->info("Photos  : {$photosDir}");
        if ($withoutPrice && $defaultPrice === '') {
            $this->warn("⚠ {$withoutPrice} produit(s) sans prix dans la légende : remplissez la colonne « prix » (sinon la ligne sera refusée),");
            $this->warn('  ou relancez avec un prix par défaut : --prix=199 --masquer --ecraser');
        } elseif ($withoutPrice) {
            $this->warn("⚠ {$withoutPrice} produit(s) sans prix dans la légende : prix par défaut {$defaultPrice} MAD appliqué, à corriger.");
        }
        if ($this->option('masquer')) {
            $this->line('Les produits seront importés masqués : Admin → Produits → filtre « Inactif », corrigez puis cochez « Actif ».');
        }
        $this->newLine();
        $this->line('Étapes suivantes :');
        $this->line('  1. Ouvrez le tableau dans Excel et vérifiez nom, catégorie, pour, prix et tailles (le stock proposé est un exemple).');
        $this->line('     Supprimez les lignes qui ne sont pas des produits (annonces, vœux…).');
        $this->line('  2. php artisan shop:import-products --simulation');
        $this->line('  3. php artisan shop:import-products --supprimer-demo');

        return self::SUCCESS;
    }

    /**
     * Regroupe les fichiers instaloader par publication :
     * 2024-05-10_14-22-31_UTC.jpg (photo seule) ou _UTC_1.jpg, _UTC_2.jpg… (carrousel), légende dans _UTC.txt.
     *
     * @return array<string, array{images: array<int, string>, caption: string}> les plus récentes d'abord
     */
    private function posts(string $dir): array
    {
        $posts = [];
        foreach (File::files($dir) as $file) {
            if (! preg_match('/^(\d{4}-\d{2}-\d{2}_\d{2}-\d{2}-\d{2}_UTC)(?:_(\d+))?\.(jpe?g|png|webp)$/i', $file->getFilename(), $m)) {
                continue; // photo de profil, vidéos, json…
            }
            $posts[$m[1]]['images'][(int) ($m[2] ?? 0)] = $file->getPathname();
        }

        foreach ($posts as $key => &$post) {
            ksort($post['images']);
            $post['images'] = array_values($post['images']);
            $txt = $dir.DIRECTORY_SEPARATOR.$key.'.txt';
            $post['caption'] = File::exists($txt) ? trim(File::get($txt)) : '';
        }
        unset($post);
        krsort($posts);

        return $posts;
    }

    /**
     * Fusionne les publications successives postées à moins de $seconds secondes d'écart
     * (même article publié en plusieurs photos), si leurs légendes sont identiques ou vides.
     */
    private function group(array $posts, int $seconds): array
    {
        ksort($posts); // de la plus ancienne à la plus récente
        $groups = [];
        $lastKey = null;
        $lastTime = null;
        foreach ($posts as $key => $post) {
            $time = \DateTime::createFromFormat('Y-m-d_H-i-s', substr($key, 0, 19), new \DateTimeZone('UTC'))->getTimestamp();
            $previous = $lastKey !== null ? $groups[$lastKey] : null;
            $sameText = $previous && ($post['caption'] === '' || $previous['caption'] === '' || $post['caption'] === $previous['caption']);
            if ($previous && $sameText && $time - $lastTime <= $seconds) {
                $groups[$lastKey]['images'] = array_merge($previous['images'], $post['images']);
                $groups[$lastKey]['caption'] = $previous['caption'] ?: $post['caption'];
            } else {
                $groups[$key] = $post;
                $lastKey = $key;
            }
            $lastTime = $time;
        }
        krsort($groups);

        return $groups;
    }

    /** Première ligne utile de la légende, sans hashtags, mentions, emojis ni prix. */
    private function name(string $caption): string
    {
        foreach (preg_split('/\R/u', $caption) as $line) {
            $line = preg_replace('/[#@][\p{L}\p{N}_.]+/u', '', $line);
            $line = preg_replace('/\d[\d\s.,]*\s*(?:dhs?|mad|dirhams?)\b/iu', '', $line);
            $line = preg_replace('/(?:prix|price)\s*:?/iu', '', $line);
            $line = preg_replace('/[^\p{L}\p{N}\s\'’&\-–,.()]/u', ' ', $line); // emojis et symboles
            $line = trim(preg_replace('/\s+/u', ' ', $line), " \t-–,.:");
            if (mb_strlen($line) >= 3 && preg_match('/\p{L}{2}/u', $line)) {
                return Str::ucfirst(Str::limit($line, 70, ''));
            }
        }

        return '';
    }

    /** « 299 dh », « Prix : 349 DHS », « 399dh au lieu de 450dh » → [prix, prix promo] */
    private function prices(string $caption): array
    {
        preg_match_all('/(\d{2,5}(?:[.,]\d{1,2})?)\s*(?:dhs?|mad|dirhams?)\b/iu', $caption, $m);
        $values = array_values(array_unique(array_map(fn ($v) => (float) str_replace(',', '.', $v), $m[1])));
        $values = array_values(array_filter($values, fn ($v) => $v >= 20));

        if (count($values) >= 2) {
            return [$this->money(max($values)), $this->money(min($values))];
        }
        if ($values) {
            return [$this->money($values[0]), ''];
        }

        return ['', ''];
    }

    private function money(float $value): string
    {
        return rtrim(rtrim(number_format($value, 2, ',', ''), '0'), ',');
    }

    private function description(string $caption): string
    {
        $text = preg_replace('/#[\p{L}\p{N}_]+/u', '', $caption);
        $text = preg_replace('/\s+/u', ' ', (string) $text);

        return Str::limit(trim($text), 500, '…');
    }

    private function guess(string $text, array $words): ?string
    {
        foreach ($words as $value => $list) {
            foreach ($list as $word) {
                if (preg_match('/\b'.preg_quote($word, '/').'s?\b/u', $text)) {
                    return $value;
                }
            }
        }

        return null;
    }

    private function cell(string $value): string
    {
        return preg_match('/[;"\r\n]/', $value) ? '"'.str_replace('"', '""', $value).'"' : $value;
    }
}
