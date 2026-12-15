<?php

namespace App\Console\Commands;

use App\Enums\Segment;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductManager;
use Database\Seeders\ProductSeeder;
use Illuminate\Console\Command;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Importe le catalogue réel depuis un tableau (CSV exporté d'Excel / Google Sheets) et un dossier de photos.
 *
 *   php artisan shop:import-products --modele          → crée storage/app/catalogue/produits.csv + photos/
 *   php artisan shop:import-products --simulation      → vérifie le fichier sans rien modifier
 *   php artisan shop:import-products --supprimer-demo  → importe et retire les produits de démonstration
 *
 * Colonnes : nom ; categorie ; pour ; matiere ; prix ; prix_promo ; tailles ; photos ; description ; vedette ; actif
 * Un produit existant (même nom) est mis à jour : on peut relancer l'import après chaque modification du tableau.
 */
class ImportProducts extends Command
{
    protected $signature = 'shop:import-products
        {fichier? : Tableau CSV (défaut : storage/app/catalogue/produits.csv)}
        {--photos= : Dossier des photos (défaut : dossier « photos » à côté du tableau)}
        {--supprimer-demo : Supprimer les produits de démonstration}
        {--simulation : Vérifier le tableau sans rien enregistrer}
        {--modele : Créer un tableau modèle à remplir}';

    protected $description = 'Importe les produits réels depuis un tableau CSV et un dossier de photos';

    private const COLUMNS = ['nom', 'categorie', 'pour', 'matiere', 'prix', 'prix_promo', 'tailles', 'photos', 'description', 'vedette', 'actif'];

    private const PHOTO_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    public function handle(ProductManager $manager): int
    {
        $file = $this->argument('fichier') ?: storage_path('app/catalogue/produits.csv');
        $photosDir = $this->option('photos') ?: dirname($file).DIRECTORY_SEPARATOR.'photos';

        if ($this->option('modele')) {
            return $this->writeTemplate($file, $photosDir);
        }

        if (! File::exists($file)) {
            $this->error("Tableau introuvable : {$file}");
            $this->line('Créez-en un avec : php artisan shop:import-products --modele');

            return self::FAILURE;
        }

        $rows = $this->readCsv($file);
        if ($rows === null) {
            return self::FAILURE;
        }

        $dry = (bool) $this->option('simulation');
        $categories = Category::all();
        $created = $updated = 0;
        $errors = [];
        $warnings = [];
        $importedIds = [];

        foreach ($rows as $line => $row) {
            [$data, $sizes, $photos, $rowErrors, $rowWarnings] = $this->parseRow($row, $categories, $photosDir);
            foreach ($rowWarnings as $w) {
                $warnings[] = "Ligne {$line} : {$w}";
            }
            if ($rowErrors) {
                foreach ($rowErrors as $e) {
                    $errors[] = "Ligne {$line} ({$row['nom']}) : {$e}";
                }

                continue;
            }

            $existing = Product::where('slug', Str::slug($data['name']))->first();
            if ($dry) {
                $existing ? $updated++ : $created++;

                continue;
            }

            $uploads = array_map(fn ($path) => new UploadedFile($path, basename($path), null, null, true), $photos);
            if ($existing) {
                if ($uploads) {
                    $existing->images()->get()->each->delete(); // les nouvelles photos remplacent les anciennes
                }
                $product = $manager->update($existing, $data, $sizes, $uploads);
                $updated++;
            } else {
                $product = $manager->create($data + ['slug' => Str::slug($data['name'])], $sizes, $uploads);
                $created++;
            }
            $importedIds[] = $product->id;
        }

        $removed = 0;
        if ($this->option('supprimer-demo') && ! $dry) {
            $demoNames = array_column(ProductSeeder::PRODUCTS, 0);
            Product::whereIn('name', $demoNames)->whereNotIn('id', $importedIds)->get()
                ->each(function (Product $p) use ($manager, &$removed) {
                    $manager->delete($p);
                    $removed++;
                });
        }

        foreach ($warnings as $w) {
            $this->warn('⚠ '.$w);
        }
        foreach ($errors as $e) {
            $this->error('✗ '.$e);
        }

        $this->newLine();
        $this->info(($dry ? '[Simulation] ' : '')."{$created} produit(s) créé(s), {$updated} mis à jour, ".count($errors).' ligne(s) en erreur'.($removed ? ", {$removed} produit(s) de démonstration supprimé(s)" : '').'.');

        return $errors ? self::FAILURE : self::SUCCESS;
    }

    /** @return array<int, array<string, string>>|null  lignes indexées par numéro de ligne du fichier */
    private function readCsv(string $file): ?array
    {
        $content = File::get($file);
        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content); // BOM UTF-8 d'Excel
        if (! mb_check_encoding($content, 'UTF-8')) {
            $content = mb_convert_encoding($content, 'UTF-8', 'Windows-1252'); // CSV Excel « classique »
        }

        $lines = preg_split('/\r\n|\r|\n/', $content);
        $header = $lines[0] ?? '';
        $delimiter = substr_count($header, ';') >= substr_count($header, ',') ? ';' : ',';

        $stream = fopen('php://temp', 'r+');
        fwrite($stream, $content);
        rewind($stream);

        $columns = array_map(fn ($c) => Str::slug(trim((string) $c), '_'), fgetcsv($stream, 0, $delimiter, '"', '') ?: []);
        $missing = array_diff(['nom', 'categorie', 'pour', 'prix', 'tailles'], $columns);
        if ($missing) {
            $this->error('Colonnes manquantes : '.implode(', ', $missing).'. Colonnes attendues : '.implode(' ; ', self::COLUMNS));

            return null;
        }

        $rows = [];
        $line = 1;
        while (($values = fgetcsv($stream, 0, $delimiter, '"', '')) !== false) {
            $line++;
            if (count(array_filter($values, fn ($v) => trim((string) $v) !== '')) === 0) {
                continue; // ligne vide
            }
            $row = array_fill_keys(self::COLUMNS, '');
            foreach ($columns as $i => $column) {
                if (array_key_exists($column, $row)) {
                    $row[$column] = trim((string) ($values[$i] ?? ''));
                }
            }
            $rows[$line] = $row;
        }
        fclose($stream);

        return $rows;
    }

    /** @return array{0: array, 1: array, 2: array, 3: array, 4: array} [données, tailles, photos, erreurs, avertissements] */
    private function parseRow(array $row, $categories, string $photosDir): array
    {
        $errors = [];
        $warnings = [];

        if ($row['nom'] === '') {
            $errors[] = 'le nom est obligatoire';
        }

        $key = Str::slug($row['categorie']);
        $category = $categories->first(fn ($c) => $c->slug === $key || Str::slug($c->name) === $key)
            ?? ($key !== '' ? $categories->first(fn ($c) => Str::startsWith($c->slug, $key) || Str::startsWith(Str::slug($c->name), $key)) : null);
        if (! $category) {
            $errors[] = "catégorie « {$row['categorie']} » inconnue (choix : ".$categories->pluck('slug')->implode(', ').')';
        }

        $segment = Segment::tryFrom(Str::slug($row['pour']));
        if (! $segment) {
            $errors[] = "« pour » doit valoir femme, homme ou enfant (reçu : « {$row['pour']} »)";
        }

        $price = $this->money($row['prix']);
        if ($price === null || $price <= 0) {
            $errors[] = "prix invalide (« {$row['prix']} »)";
        }
        $sale = $row['prix_promo'] === '' ? null : $this->money($row['prix_promo']);
        if ($row['prix_promo'] !== '' && ($sale === null || $sale <= 0)) {
            $errors[] = "prix promo invalide (« {$row['prix_promo']} »)";
        } elseif ($sale !== null && $price !== null && $sale >= $price) {
            $errors[] = 'le prix promo doit être inférieur au prix';
        }

        $sizes = [];
        foreach (preg_split('/[,|\/]+/', $row['tailles']) as $chunk) {
            if (trim($chunk) === '') {
                continue;
            }
            if (! preg_match('/^\s*(.+?)\s*[=:]\s*(\d+)\s*$/u', $chunk, $m)) {
                $errors[] = "taille « ".trim($chunk)." » : écrivez taille=stock (ex. M=5)";

                continue;
            }
            $sizes[] = ['size' => $m[1], 'stock' => (int) $m[2]];
        }
        if (! $sizes && $row['tailles'] !== '') {
            $errors[] = 'aucune taille valide';
        } elseif ($row['tailles'] === '') {
            $errors[] = 'indiquez au moins une taille avec son stock (ex. S=5, M=8 ou Taille unique=10)';
        }

        $photos = [];
        foreach (preg_split('/[|,]+/', $row['photos']) as $name) {
            $name = trim($name);
            if ($name === '') {
                continue;
            }
            $path = $photosDir.DIRECTORY_SEPARATOR.$name;
            if (! File::exists($path)) {
                $warnings[] = "photo introuvable : {$name}";
            } elseif (! in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), self::PHOTO_EXTENSIONS, true)) {
                $warnings[] = "format non pris en charge : {$name} (JPG, PNG ou WebP)";
            } else {
                $photos[] = $path;
            }
        }
        if (! $photos && ! $errors) {
            $warnings[] = "« {$row['nom']} » n'a pas de photo";
        }

        $data = [
            'name' => $row['nom'],
            'category_id' => $category?->id,
            'segment' => $segment?->value,
            'material' => Str::slug($row['matiere']) ?: 'coton',
            'price' => $price,
            'sale_price' => $sale,
            'description' => $row['description'] ?: null,
            'is_featured' => $this->yes($row['vedette'], false),
            'is_active' => $this->yes($row['actif'], true),
        ];

        return [$data, $sizes, $photos, $errors, $warnings];
    }

    /** « 449 », « 449,00 », « 1 299,90 MAD » → 449.0 / 1299.9 */
    private function money(string $value): ?float
    {
        $clean = str_replace([' ', "\u{00A0}", "\u{202F}"], '', $value);
        $clean = preg_replace('/[^\d,.]/', '', $clean);
        if ($clean === '') {
            return null;
        }
        $clean = str_contains($clean, ',') ? str_replace(['.', ','], ['', '.'], $clean) : $clean;

        return is_numeric($clean) ? round((float) $clean, 2) : null;
    }

    private function yes(string $value, bool $default): bool
    {
        $v = Str::lower(Str::ascii(trim($value)));

        return $v === '' ? $default : in_array($v, ['oui', 'o', 'yes', 'y', '1', 'x', 'vrai', 'true'], true);
    }

    private function writeTemplate(string $file, string $photosDir): int
    {
        if (File::exists($file)) {
            $this->warn("Le tableau existe déjà, il n'a pas été écrasé : {$file}");

            return self::SUCCESS;
        }

        File::ensureDirectoryExists(dirname($file));
        File::ensureDirectoryExists($photosDir);

        $rows = [
            self::COLUMNS,
            ['Exemple – Pyjama satin', 'pyjamas', 'femme', 'satin', '449', '379', 'S=5, M=8, L=6, XL=3', 'pyjama-satin-rose-1.jpg | pyjama-satin-rose-2.jpg', 'Satin fluide, coupe ample, finitions soignées.', 'oui', 'oui'],
            ['Exemple – Peignoir polaire', 'peignoirs', 'femme', 'polaire', '399', '', 'S=4, M=6, L=4', 'peignoir-nuage.jpg', 'Polaire ultra-douce et chaude.', 'non', 'oui'],
            ['Exemple – Pyjama enfant', 'pyjamas', 'enfant', 'coton', '199', '', '4 ans=5, 6 ans=5, 8 ans=4', 'pyjama-ourson.jpg', 'Coton doux pour les petits.', 'oui', 'oui'],
        ];
        $out = "\xEF\xBB\xBF".implode("\r\n", array_map(
            fn ($r) => implode(';', array_map(fn ($v) => str_contains($v, ';') || str_contains($v, '"') ? '"'.str_replace('"', '""', $v).'"' : $v, $r)),
            $rows,
        ))."\r\n";
        File::put($file, $out);

        $this->info("Tableau modèle créé : {$file}");
        $this->info("Déposez vos photos dans : {$photosDir}");
        $this->line('Catégories disponibles : '.Category::orderBy('position')->pluck('slug')->implode(', '));

        return self::SUCCESS;
    }
}
