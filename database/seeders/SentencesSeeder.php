<?php

namespace Database\Seeders;

use App\Models\Collect\Sentence;
use Illuminate\Database\Seeder;

class SentencesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // TODO DELETE NOTION
        $s = new Sentence();
        $s->value = "Frédéric avance prudemment jusqu’au portillon.";
        $s->bloc_id = 1;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il saute à pieds joints dans la neige.";
        $s->bloc_id = 1;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il jette les yeux derrière lui.";
        $s->bloc_id = 1;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "J’avance prudemment jusqu’au portillon.";
        $s->bloc_id = 1;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je saute à pieds joints dans la neige.";
        $s->bloc_id = 1;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je jette les yeux derrière moi.";
        $s->bloc_id = 1;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il fait un grand pas prudent.";
        $s->bloc_id = 2;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il prend son élan.";
        $s->bloc_id = 2;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il voit son empreinte.";
        $s->bloc_id = 2;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il le peut.";
        $s->bloc_id = 2;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je fais un grand pas prudent.";
        $s->bloc_id = 2;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je prends mon élan.";
        $s->bloc_id = 2;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je vois mon empreinte.";
        $s->bloc_id = 2;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je le peux.";
        $s->bloc_id = 2;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il est satisfait.";
        $s->bloc_id = 3;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je suis satisfait.";
        $s->bloc_id = 3;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il avale la neige à pleine bouche.";
        $s->bloc_id = 4;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Il voit son empreinte.";
        $s->bloc_id = 5;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Il est satisfait. Ils sont satisfaits.";
        $s->bloc_id = 6;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Elle est satisfaite. Elles sont satisfaites.";
        $s->bloc_id = 6;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "un grand pas prudent ";
        $s->bloc_id = 7;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "son empreinte ";
        $s->bloc_id = 7;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "des flocons ";
        $s->bloc_id = 7;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "sa trace";
        $s->bloc_id = 7;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "On remonte sur Paris.";
        $s->bloc_id = 8;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Les derniers vacanciers de septembre plient leurs parasols.";
        $s->bloc_id = 8;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Ils rangent leurs affaires.";
        $s->bloc_id = 8;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Vous recommencez l’école.";
        $s->bloc_id = 8;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Ils prennent leur sac.";
        $s->bloc_id = 9;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il attend Georges.";
        $s->bloc_id = 9;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Sur la plage de Saint-Clair, les derniers vacanciers plient leurs parasols inutiles.";
        $s->bloc_id = 10;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Vous recommencez l'école dans une semaine.";
        $s->bloc_id = 10;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Ricky Miller frissonne sous son tee-shirt.";
        $s->bloc_id = 10;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Georges le rejoint sur le sable.";
        $s->bloc_id = 10;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Ils rangent leurs affaires.";
        $s->bloc_id = 11;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Ils partent vers le sommet de la falaise.";
        $s->bloc_id = 11;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Georges le rejoint sur le sable. Georges rejoint son frère sur le sable.";
        $s->bloc_id = 11;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Le Lavandou";
        $s->bloc_id = 12;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "Ricky Miller";
        $s->bloc_id = 12;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "Georges";
        $s->bloc_id = 12;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "leurs affaires";
        $s->bloc_id = 12;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "le sommet";
        $s->bloc_id = 12;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "la falaise";
        $s->bloc_id = 12;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "les derniers vacanciers";
        $s->bloc_id = 12;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "les parasols inutiles";
        $s->bloc_id = 12;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "les voitures familiales";
        $s->bloc_id = 12;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "une belle énergie";
        $s->bloc_id = 12;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "la plage de Saint-Clair ";
        $s->bloc_id = 13;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "les derniers vacanciers de septembre ";
        $s->bloc_id = 13;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "la sortie du Lavandou ";
        $s->bloc_id = 13;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "les coffres des voitures familiales ";
        $s->bloc_id = 13;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "les jouets des enfants ";
        $s->bloc_id = 13;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "Gulliver voyage d’ile en ile";
        $s->bloc_id = 14;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Gulliver et son frère voyagent d’ile en ile.";
        $s->bloc_id = 14;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "J’envoie des baisers aux dames.";
        $s->bloc_id = 14;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je galope à cheval sur une brindille.";
        $s->bloc_id = 14;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous envoyons des baisers aux dames.";
        $s->bloc_id = 14;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous galopons à cheval sur une brindille.";
        $s->bloc_id = 14;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Toute la population vient le regarder.";
        $s->bloc_id = 15;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "J’obéis à la baguette de la fillette.";
        $s->bloc_id = 15;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je viens ";
        $s->bloc_id = 15;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je prends un verre de vin.";
        $s->bloc_id = 15;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je dois recommencer les mêmes sottises.";
        $s->bloc_id = 15;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous obéissons à la baguette de la fillette.";
        $s->bloc_id = 15;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous venons.";
        $s->bloc_id = 15;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous prenons un verre de vin.";
        $s->bloc_id = 15;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous le pouvons.";
        $s->bloc_id = 15;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous devons recommencer les mêmes sottises.";
        $s->bloc_id = 15;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je suis sur une immense table.";
        $s->bloc_id = 16;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous sommes sur une immense table.";
        $s->bloc_id = 16;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je vais…";
        $s->bloc_id = 16;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous allons…";
        $s->bloc_id = 16;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Au XVIIIe siècle, Gulliver et son frère voyagent d’ile en ile.";
        $s->bloc_id = 17;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "des personnages minuscules";
        $s->bloc_id = 18;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "une immense table";
        $s->bloc_id = 18;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "la baguette de la fillette";
        $s->bloc_id = 19;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "la langue du pays";
        $s->bloc_id = 19;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "Il saute au bas de son lit.";
        $s->bloc_id = 20;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu sautes au bas de ton lit.";
        $s->bloc_id = 20;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il choisit son costume de golf.";
        $s->bloc_id = 21;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il veut l’écorcher.";
        $s->bloc_id = 21;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu choisis ton costume de golf.";
        $s->bloc_id = 21;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il va aux lavabos.";
        $s->bloc_id = 22;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il a faim.";
        $s->bloc_id = 22;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu vas aux lavabos.";
        $s->bloc_id = 22;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu as faim.";
        $s->bloc_id = 22;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Sous le robinet, celui-là pétrit sa tête couverte de mousse.";
        $s->bloc_id = 23;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Il le brosse rapidement.";
        $s->bloc_id = 23;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Il choisit un costume de golf.";
        $s->bloc_id = 24;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Il met ses pantoufles.";
        $s->bloc_id = 24;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Il le brosse rapidement.";
        $s->bloc_id = 24;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Il va aux lavabos.";
        $s->bloc_id = 24;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Il saute au bas de son lit.";
        $s->bloc_id = 24;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Vous sautez au bas de votre lit.";
        $s->bloc_id = 25;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Vous choisissez votre costume de golf.";
        $s->bloc_id = 26;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Vous allez aux lavabos.";
        $s->bloc_id = 27;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Vous avez faim.";
        $s->bloc_id = 27;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "ton lit ";
        $s->bloc_id = 28;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "tes pantoufles ";
        $s->bloc_id = 28;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "tes camarades ";
        $s->bloc_id = 28;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "sa toilette ";
        $s->bloc_id = 28;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "le robinet ";
        $s->bloc_id = 28;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "le visage";
        $s->bloc_id = 28;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "les poches de ton costume bleu ";
        $s->bloc_id = 29;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "ton costume de golf";
        $s->bloc_id = 29;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "Un homme attendait et ne partait pas.";
        $s->bloc_id = 30;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "On voyait mal.";
        $s->bloc_id = 30;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Ses biceps roulaient sous le pull-over.";
        $s->bloc_id = 30;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il était certain.";
        $s->bloc_id = 30;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il portait une casquette à visière.";
        $s->bloc_id = 30;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il avait une musette sur le côté.";
        $s->bloc_id = 30;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il avait une musette sur le côté.";
        $s->bloc_id = 31;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Aussitôt, l’homme entre.";
        $s->bloc_id = 31;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Il avait une musette sur le côté.";
        $s->bloc_id = 32;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Harp ouvre la porte.";
        $s->bloc_id = 32;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Mes parents ferment la porte.";
        $s->bloc_id = 32;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "L’homme parait gigantesque à Harp. La femme parait gigantesque à Harp.";
        $s->bloc_id = 33;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Les hommes paraissent gigantesques à Harp.";
        $s->bloc_id = 33;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Les femmes paraissent gigantesques à Harp.";
        $s->bloc_id = 33;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Il était certain. Ils sont certains. Elle est certaine. Elles sont certaines.";
        $s->bloc_id = 33;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "sa tête";
        $s->bloc_id = 34;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "ses biceps";
        $s->bloc_id = 34;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "l’étranger";
        $s->bloc_id = 34;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "mes parents";
        $s->bloc_id = 34;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "Harp";
        $s->bloc_id = 34;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "ce type";
        $s->bloc_id = 34;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "un jean trop large";
        $s->bloc_id = 34;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "des baskets démodées";
        $s->bloc_id = 34;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "le bouton de la porte";
        $s->bloc_id = 35;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "le sommet de sa tête";
        $s->bloc_id = 35;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "la bandoulière de toile";
        $s->bloc_id = 35;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "une casquette à visière";
        $s->bloc_id = 35;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "La petite sœur était un personnage plaisant.";
        $s->bloc_id = 36;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elle criait quand on la coiffait.";
        $s->bloc_id = 36;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Paul faisait plonger sa poupée dans la lessiveuse.";
        $s->bloc_id = 36;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu criais.";
        $s->bloc_id = 36;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu étais un personnage plaisant.";
        $s->bloc_id = 36;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu fondais en larmes.";
        $s->bloc_id = 36;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je criais.";
        $s->bloc_id = 36;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elle repoussait la bonne soupe avec rage.";
        $s->bloc_id = 37;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Paul plonge la poupée dans la lessiveuse pour distraire sa sœur.";
        $s->bloc_id = 38;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Elle repoussait la bonne soupe avec rage. Elle la réclamait en sanglotant.";
        $s->bloc_id = 38;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "On la coiffait.";
        $s->bloc_id = 38;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "La petite sœur était un personnage plaisant.";
        $s->bloc_id = 39;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Les petites sœurs étaient des personnages plaisants.";
        $s->bloc_id = 39;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Vous étiez des personnages plaisants.";
        $s->bloc_id = 40;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Vous éclatiez de rire.";
        $s->bloc_id = 40;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Vous fondiez en larmes.";
        $s->bloc_id = 40;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Vous criiez.";
        $s->bloc_id = 40;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "la porte du placard";
        $s->bloc_id = 41;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "À ce moment-là, ce profond silence nous effrayait.";
        $s->bloc_id = 42;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Mon compagnon semblait nerveux.";
        $s->bloc_id = 42;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "On n’entendait que le bruit des armes.";
        $s->bloc_id = 42;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous approchions de terres inconnues.";
        $s->bloc_id = 42;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Les vigies se relayaient sur la hune.";
        $s->bloc_id = 42;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Les marins nous observaient sans un mot.";
        $s->bloc_id = 42;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Voulaient-ils me laisser faire ?";
        $s->bloc_id = 42;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je caressais la crosse de mon pistolet.";
        $s->bloc_id = 42;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je voyais la plage s’approcher.";
        $s->bloc_id = 42;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Depuis le pont du navire, les marins nous observent sans un mot.";
        $s->bloc_id = 43;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "À ce moment-là, ce profond silence nous effraie.";
        $s->bloc_id = 43;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Depuis le pont du navire, les marins nous observent sans un mot.";
        $s->bloc_id = 44;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "À ce moment-là, ce profond silence nous effraie.";
        $s->bloc_id = 44;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "La chaleur est étouffante, humide et pesante.";
        $s->bloc_id = 45;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "L’air est étouffant, humide et pesant.";
        $s->bloc_id = 45;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Mon compagnon semble nerveux. Mes compagnons semblent nerveux.";
        $s->bloc_id = 45;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Ma compagne semble nerveuse. Mes compagnes semblent nerveuses.";
        $s->bloc_id = 45;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "la crosse de mon pistolet";
        $s->bloc_id = 46;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "le pont du navire";
        $s->bloc_id = 46;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "le paysage de cette ile sinistre";
        $s->bloc_id = 46;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "les rames du canot";
        $s->bloc_id = 46;
        $s->notion_id = 2;
        $s->save();

        $s = new Sentence();
        $s->value = "Collecte de la semaine 5 ";
        $s->bloc_id = 47;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "J’obéissais à l’ordre, à la voix ou à la baguette de la fillette.";
        $s->bloc_id = 47;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "J’étais sur une immense table.";
        $s->bloc_id = 47;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "J’allais et je venais.";
        $s->bloc_id = 47;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je galopais à cheval sur une brindille.";
        $s->bloc_id = 47;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "J’envoyais des baisers aux dames.";
        $s->bloc_id = 47;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je le pouvais.";
        $s->bloc_id = 47;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je prenais un verre de vin.";
        $s->bloc_id = 47;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous obéissions à l’ordre, à la voix ou à la baguette de la fillette.";
        $s->bloc_id = 47;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous étions sur une immense table.";
        $s->bloc_id = 47;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous allions et nous venions.";
        $s->bloc_id = 47;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous galopions à cheval sur une brindille.";
        $s->bloc_id = 47;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous envoyions des baisers aux dames.";
        $s->bloc_id = 47;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous le pouvions.";
        $s->bloc_id = 47;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous prenions un verre de vin.";
        $s->bloc_id = 47;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Une petite bête à plumes a sauté dans son panier et a écrasé les fraises comme un forcené.";
        $s->bloc_id = 48;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elle a tenté de l’écarter.";
        $s->bloc_id = 48;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Sa mère a poussé de hauts cris.";
        $s->bloc_id = 48;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Un jour, Aveline cueillait des fraises dans la forêt.";
        $s->bloc_id = 49;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Toute la nuit, la petite bête à plumes manifeste son mécontentement.";
        $s->bloc_id = 49;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Toute la nuit, la petite bête à plumes manifeste son mécontentement.";
        $s->bloc_id = 50;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Un dindonnet a sauté dans son panier";
        $s->bloc_id = 50;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Cette bête à plumes est un wanga !";
        $s->bloc_id = 51;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Ces bêtes à plumes sont des wangas !";
        $s->bloc_id = 51;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "J’ai trouvé un serpent à sonnette.";
        $s->bloc_id = 52;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu as trouvé un serpent à sonnette.";
        $s->bloc_id = 52;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "J’ai jeté ma sœur par la fenêtre.";
        $s->bloc_id = 52;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu as jeté ta sœur par la fenêtre.";
        $s->bloc_id = 52;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "J’ai pris la boite à sucre.";
        $s->bloc_id = 53;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "J’ai dit d'une voix ensommeillée : …";
        $s->bloc_id = 53;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je n’ai pas pu boire.";
        $s->bloc_id = 53;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "J’ai voulu me couper une tartine.";
        $s->bloc_id = 53;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu as pris la boite à sucre.";
        $s->bloc_id = 53;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu n’as pas pu boire.";
        $s->bloc_id = 53;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu as dit d'une voix ensommeillée : …";
        $s->bloc_id = 53;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu as voulu te couper une tartine.";
        $s->bloc_id = 53;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elle a dit : « Salut ! »";
        $s->bloc_id = 53;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elle m’a fait un clin d’œil.";
        $s->bloc_id = 53;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je suis retourné dans ma chambre.";
        $s->bloc_id = 54;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu es retourné dans ta chambre.";
        $s->bloc_id = 54;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elle est allée se percher.";
        $s->bloc_id = 54;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elles ont vidé les raviolis tout mous dans la casserole.";
        $s->bloc_id = 55;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elles ont versé du gruyère râpé.";
        $s->bloc_id = 55;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elles ont attendu.";
        $s->bloc_id = 56;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elle est partie dans ses souvenirs.";
        $s->bloc_id = 57;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elles sont parties dans leurs souvenirs.";
        $s->bloc_id = 57;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elles ont pensé à lui. Elles ont pensé à leur grand-père.";
        $s->bloc_id = 58;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Ce vinaigre était l’œuvre de M.Balsamique.";
        $s->bloc_id = 59;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Ces vinaigres étaient les œuvres de M.Balsamique.";
        $s->bloc_id = 59;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Elle a filé au rayon des surgelés.";
        $s->bloc_id = 60;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elles ont filé au rayon des surgelés.";
        $s->bloc_id = 60;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elle a vu les volailles.";
        $s->bloc_id = 61;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elle a choisi un poulet.";
        $s->bloc_id = 61;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elles ont vu les volailles.";
        $s->bloc_id = 61;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elles ont choisi un poulet.";
        $s->bloc_id = 61;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elle est arrivée sur le parking.";
        $s->bloc_id = 62;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "La jeune femme est entrée dans le magasin.";
        $s->bloc_id = 62;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Les jeunes femmes sont entrées dans le magasin.";
        $s->bloc_id = 62;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elle est allée ensuite au rayon des sucreries.";
        $s->bloc_id = 62;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elle est passée entre les piles de caisses de légumes.";
        $s->bloc_id = 62;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elles sont arrivées sur le parking.";
        $s->bloc_id = 62;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elles sont allées ensuite au rayon des sucreries.";
        $s->bloc_id = 62;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elles sont passées entre les piles de caisses de légumes.";
        $s->bloc_id = 62;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Un peu plus loin, elles ont vu les volailles.";
        $s->bloc_id = 63;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Elles sont montées dans la voiture.";
        $s->bloc_id = 63;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Que ces bouteilles étaient lourdes ! Que cette bouteille était lourde !";
        $s->bloc_id = 64;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Que ce pack était lourd ! Que ces packs étaient lourds !";
        $s->bloc_id = 64;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu as déposé les courses dans le coffre";
        $s->bloc_id = 65;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elle a réfléchi.";
        $s->bloc_id = 66;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu as réfléchi.";
        $s->bloc_id = 66;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu as déposé les courses dans le coffre.";
        $s->bloc_id = 66;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elle est revenue à sa voiture.";
        $s->bloc_id = 67;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elle est montée dans la voiture.";
        $s->bloc_id = 67;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Plusieurs paquets sont tombés.";
        $s->bloc_id = 67;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu (Agnès) es revenue à ta voiture.";
        $s->bloc_id = 67;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu (Agnès) es montée dans la voiture.";
        $s->bloc_id = 67;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Vous (Agnès et Anaïs) êtes montées dans la voiture.";
        $s->bloc_id = 67;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elles ont rangé le chariot.";
        $s->bloc_id = 68;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Il leva la tête en tremblant.";
        $s->bloc_id = 69;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il continua d’avancer.";
        $s->bloc_id = 69;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Ils levèrent la tête en tremblant.";
        $s->bloc_id = 69;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Ils continuèrent d’avancer.";
        $s->bloc_id = 69;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Amadou reprit sa course.";
        $s->bloc_id = 70;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il vit un oiseau de grande taille.";
        $s->bloc_id = 70;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il fit un bond et fléchit sous le poids de l’oiseau.";
        $s->bloc_id = 70;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Amadou et Androu reprirent leur course.";
        $s->bloc_id = 70;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Ils virent un oiseau de grande taille.";
        $s->bloc_id = 70;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Ils firent un bond et fléchirent sous le poids de l’oiseau.";
        $s->bloc_id = 70;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il leva la tête.";
        $s->bloc_id = 71;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Amadou se sentit faible et angoissé.";
        $s->bloc_id = 72;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Amadou et Androu se sentirent faibles et angoissés.";
        $s->bloc_id = 72;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Blanquette se sentit faible et angoissée.";
        $s->bloc_id = 72;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Blanquette et Blanchette se sentirent faibles et angoissées.";
        $s->bloc_id = 72;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Il résista à l’équipage.";
        $s->bloc_id = 73;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il appela ses habitants les Indiens.";
        $s->bloc_id = 73;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il fit route.";
        $s->bloc_id = 74;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il put enfin triompher.";
        $s->bloc_id = 74;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Un continent inconnu lui barre le chemin.";
        $s->bloc_id = 75;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Un continent inconnu barre le chemin à Christophe Colomb.";
        $s->bloc_id = 75;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Christophe Colomb lui résiste. Christophe Colomb résiste à l’équipage.";
        $s->bloc_id = 75;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Il l’aborde. Il aborde le rivage.";
        $s->bloc_id = 75;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "La méchante femme réveilla les enfants.";
        $s->bloc_id = 76;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Gretel partagea son pain avec Hansel.";
        $s->bloc_id = 76;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Hansel consola sa sœur.";
        $s->bloc_id = 76;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Les enfants marchèrent pendant deux jours.";
        $s->bloc_id = 76;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Puis, ils allèrent dans la forêt.";
        $s->bloc_id = 76;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Sa méchante femme avait décidé de les abandonner dans la forêt.";
        $s->bloc_id = 77;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "La lune fut haute.";
        $s->bloc_id = 78;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Ils virent une maison.";
        $s->bloc_id = 78;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tôt le matin, la méchante femme réveilla les enfants.";
        $s->bloc_id = 79;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Tôt le matin, la méchante femme les réveilla.";
        $s->bloc_id = 79;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Bientôt, nous verrons les miettes de pain semées en venant.";
        $s->bloc_id = 79;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Bientôt, nous les verrons.";
        $s->bloc_id = 79;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Hansel consola sa sœur. Hansel la consola.";
        $s->bloc_id = 79;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Les miettes nous montreront le chemin de la maison.";
        $s->bloc_id = 79;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "La lune est haute. Le soleil est haut.";
        $s->bloc_id = 80;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Les étoiles sont hautes. Les nuages sont hauts.";
        $s->bloc_id = 80;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Sa mère poussa de hauts cris.";
        $s->bloc_id = 81;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Deux dindonnets sautèrent dans son panier.";
        $s->bloc_id = 81;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Ils écrasèrent les fraises comme des forcenés.";
        $s->bloc_id = 81;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il vint dans l’entrée.";
        $s->bloc_id = 82;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il dit : …";
        $s->bloc_id = 82;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Harp voulut répondre.";
        $s->bloc_id = 82;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il fut étonné.";
        $s->bloc_id = 82;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Harp put mieux les voir.";
        $s->bloc_id = 82;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Ils vinrent dans l’entrée.";
        $s->bloc_id = 82;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Ils dirent …";
        $s->bloc_id = 82;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu oublieras tous les désagréments rencontrés au cours de la journée.";
        $s->bloc_id = 83;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu lui passeras tout.";
        $s->bloc_id = 83;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il vous regardera avec tellement de bonheur dans les yeux.";
        $s->bloc_id = 83;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il s'ennuiera et il aboiera.";
        $s->bloc_id = 83;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Vous oublierez tous les désagréments rencontrés au cours de la journée.";
        $s->bloc_id = 83;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Vous lui passerez tout.";
        $s->bloc_id = 83;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu seras absent toute la journée.";
        $s->bloc_id = 83;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il sera malheureux.";
        $s->bloc_id = 83;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu auras un jour un chien.";
        $s->bloc_id = 84;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu devras t’en occuper régulièrement.";
        $s->bloc_id = 84;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu ne pourras pas le laisser seul chez toi.";
        $s->bloc_id = 84;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il voudra sortir tous les jours.";
        $s->bloc_id = 84;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Les voisins voudront avoir la paix.";
        $s->bloc_id = 84;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Des promenades fréquentes lui feront le plus grand bien.";
        $s->bloc_id = 84;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Vous serez absents de chez vous toute la journée.";
        $s->bloc_id = 84;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Vous aurez un jour un chien.";
        $s->bloc_id = 84;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Vous devrez vous en occuper régulièrement.";
        $s->bloc_id = 84;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Vous ne pourrez pas le laisser seul chez vous.";
        $s->bloc_id = 84;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Tu nourriras ton chien. Tu le nourriras.";
        $s->bloc_id = 85;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Des promenades fréquentes lui feront du bien.";
        $s->bloc_id = 85;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Des promenades fréquentes feront du bien à ton chien.";
        $s->bloc_id = 85;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Je retournerai dans ma chambre.";
        $s->bloc_id = 86;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je jetterai ma sœur par la fenêtre.";
        $s->bloc_id = 86;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je regarderai Marie s'éloigner.";
        $s->bloc_id = 86;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "La sirène nagera paresseusement.";
        $s->bloc_id = 86;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je commencerai à m’énerver.";
        $s->bloc_id = 86;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "On me frappera sur l'épaule.";
        $s->bloc_id = 86;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je prendrai la boite à sucre.";
        $s->bloc_id = 87;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je ne pourrai pas boire mon chocolat.";
        $s->bloc_id = 87;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il y aura une sirène.";
        $s->bloc_id = 87;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je voudrai me couper une tartine.";
        $s->bloc_id = 87;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elle ira se percher sur un poteau électrique.";
        $s->bloc_id = 87;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Elle dira : « Salut ! »";
        $s->bloc_id = 87;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Je trouverai un serpent à sonnettes dans la boite à sucre. Je le trouverai dans la boite à sucre.";
        $s->bloc_id = 88;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "Je jetterai ma sœur par la fenêtre. Je la jetterai par la fenêtre.";
        $s->bloc_id = 88;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "J’attraperai mon cartable au lasso. Je l’attraperai au lasso.";
        $s->bloc_id = 88;
        $s->notion_id = 3;
        $s->save();

        $s = new Sentence();
        $s->value = "On l’écoutera.";
        $s->bloc_id = 89;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il voyagera de pays en pays.";
        $s->bloc_id = 89;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il racontera des histoires à n’en plus finir.";
        $s->bloc_id = 89;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Ils voyageront de pays en pays.";
        $s->bloc_id = 89;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Les gens oublieront leur existence.";
        $s->bloc_id = 89;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Ils raconteront des histoires à n’en plus finir.";
        $s->bloc_id = 89;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il ne pourra sans doute pas faire autrement.";
        $s->bloc_id = 90;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Au hasard d’un naufrage, il finira peut-être par arriver sur une ile déserte.";
        $s->bloc_id = 90;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "On ne les verra pas pendant longtemps.";
        $s->bloc_id = 90;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Mais un jour, il reviendra.";
        $s->bloc_id = 90;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Il sera vieux.";
        $s->bloc_id = 90;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "On voudra toujours une nouvelle histoire !";
        $s->bloc_id = 90;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Ils ne pourront sans doute pas faire autrement.";
        $s->bloc_id = 90;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Au hasard d’un naufrage, ils finiront peut-être par arriver sur une ile déserte.";
        $s->bloc_id = 90;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Mais un jour, ils reviendront.";
        $s->bloc_id = 90;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Ils seront vieux.";
        $s->bloc_id = 90;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "En face, l’ile restera silencieuse.";
        $s->bloc_id = 91;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Le temps passera, monotone.";
        $s->bloc_id = 91;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Le soir tombera.";
        $s->bloc_id = 91;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Au bout d'un moment, la fumée diminuera.";
        $s->bloc_id = 91;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous pousserons le portail.";
        $s->bloc_id = 91;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous arriverons à une digue.";
        $s->bloc_id = 91;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous chercherons un buisson pour nous dissimuler.";
        $s->bloc_id = 91;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Le lieu sera solitaire, sauvage.";
        $s->bloc_id = 92;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "L’air deviendra tiède.";
        $s->bloc_id = 92;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous irons dans le pré.";
        $s->bloc_id = 92;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Puis nous courrons sans nous retourner.";
        $s->bloc_id = 92;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous gravirons la digue.";
        $s->bloc_id = 92;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Sur le sable, nous verrons des traces de pieds nus.";
        $s->bloc_id = 92;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous aurons peur.";
        $s->bloc_id = 92;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous nous assoupirons.";
        $s->bloc_id = 92;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous reviendrons à la plage.";
        $s->bloc_id = 92;
        $s->notion_id = 1;
        $s->save();

        $s = new Sentence();
        $s->value = "Nous sortirons de notre retraite.";
        $s->bloc_id = 92;
        $s->notion_id = 1;
        $s->save();


    }
}
