<?php

namespace App\Controller;

use App\Entity\Artist;
use App\Entity\Publication;
use App\Entity\Track;
use App\Entity\Genre;
use App\Form\PublicationFormType;
use App\Form\ArtistFormType;
use App\Form\TrackFormType;
use App\Form\GenreFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;

class MusicController extends AbstractController
{
    /**
     * Entity-Manager-Objekt für alle Methoden
     *
     * @var EntityManagerInterface
     */
    private EntityManagerInterface $em;

    /**
     * Alle Musik Genres
     *
     * @var array
     */
    private array $genres;

    /**
     * Konstruktor für EM-Objekt
     *
     * @param EntityManagerInterface $em
     */
    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    #[Route('/', name: 'index_music')]
    public function index(): Response
    {
        return $this->render('music/index.html.twig', [


        ]);
    }

    #[Route('/artists', name: 'artist_list')]
    public function artistList(): Response
    {
        # Anzahl aller Artists
        $count = $this->em->getRepository(Artist::class)->count([]);

        # Alle Musiker aus der Datenbank holen und alpabetisch sortieren
        $artists = $this->em->getRepository(Artist::class)->findBy(array(), array('name' => 'ASC'));

        # Veröffentlichungen 
        $publications = $this->em->getRepository(Publication::class)->findAll();

        # Anzahl der Veröffentlichungen
        $publicationsCount = $this->em->getRepository(Publication::class)->count([]);

        // dd($publicationsCount);

        # Alle Genres aus der Datenbank holen
        $genres = $this->em->getRepository(Genre::class)->findAll();

        // dd($genres);

        return $this->render('music/artist.list.html.twig', [

            'artists' => $artists,
            'publications' => $publications,
            'genres' => $genres,
            'count' => $count,
            'publicationsCount' => $publicationsCount
        ]);
    }

    #[Route('/artist/{id}', name: 'artist_releases')]
    public function releasesByArtistID(int $id): Response
    {
        # Artist aus der Datenbank holen
        $artist = $this->em->getRepository(Artist::class)->find($id);

        # Veröffentlichungen 
        $publications = $this->em->getRepository(Publication::class)->findBy(['artist' => $id]);

        # Anzahl der Veröffentlichungen
        $countPublications = count($publications);

        # Tracks aus der Datenbank holen die zu den Veröffentlichungen passen
        $tracks = $this->em->getRepository(Track::class)->findBy(['publication' => $publications]);

        return $this->render('music/releases.html.twig', [

            'artist' => $artist,
            'publications' => $publications,
            'tracks' => $tracks,
            'countPublications' => $countPublications
        ]);
    }

    #[Route('/new-album', name: 'new_album')]
    public function newEntry(Request $request): Response
    {
        # Form-Objekt aus eigenem Form-Typ bilden
        $form = $this->createForm(PublicationFormType::class);

        # Daten aus dem Formular auslesen
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $newEntry = $form->getData();

            # Bezug zu den versendeten Formulardaten herstellen
            $this->em->persist($newEntry);

            # Daten speichern
            $this->em->flush();

            # Weiterleitung zum Artist des angelegeten Albums
            return $this->redirectToRoute('artist_releases', ['id' => $newEntry->getArtist()->getId()]);

        }

        return $this->render('music/form.music.html.twig', [

            'form' => $form->createView(),
        ]);
    }


    #[Route('/artist/album/bearbeiten/{id}', name: 'edit_album')]
    public function editPublication(Request $request, int $id): Response
    {
        # Publication aus der Datenbank holen
        $publication = $this->em->getRepository(Publication::class)->find($id);

        if (!$publication) {
            throw $this->createNotFoundException();
        }

        # Form-Objekt aus eigenem Form-Typ bilden
        $form = $this->createForm(PublicationFormType::class, $publication);

        # Daten aus dem Formular auslesen
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            # Daten speichern
            $this->em->flush();

            # Witerleitung zu den einzelnen Veröffentlichungen des jewiligen Artists
            return $this->redirectToRoute('artist_releases', ['id' => $publication->getArtist()->getId()]);
        }

        return $this->render('music/form.music.html.twig', [

            'form' => $form->createView(),
        ]);
    }


    #[Route('{artist_id}/album/loeschen/{id}', name: 'delete_album')]
    public function deletePublication(int $id): Response
    {
        # Publication aus der Datenbank holen
        $publication = $this->em->getRepository(Publication::class)->find($id);

        if (!$publication) {
            throw $this->createNotFoundException();
        }

        # löschen
        $this->em->remove($publication);
        $this->em->flush();

        # Weiterleitung zu den veröffentlichungen des Artist
        return $this->redirectToRoute('artist_releases', ['id' => $publication->getArtist()->getId()]);
    }

    #[Route('/new-artist', name: 'new_artist')]
    public function newArtist(Request $request): Response
    {

        # Form-Objekt aus eigenem Form-Typ bilden
        $form = $this->createForm(ArtistFormType::class);

        # Daten aus dem Formular auslesen
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $newEntry = $form->getData();

            # Bezug zu den versendeten Formulardaten herstellen
            $this->em->persist($newEntry);

            # Daten speichern
            $this->em->flush();

            # Weiterleitung zu Liste
            return $this->redirectToRoute('artist_list');
        }

        return $this->render('music/form.music.html.twig', [

            'form' => $form->createView(),
        ]);
    }


    #[Route('/artist/bearbeiten/{id}', name: 'edit_artist')]
    public function editArtist(Request $request, int $id): Response
    {

        # Artist aus der Datenbank holen
        $artist = $this->em->getRepository(Artist::class)->find($id);

        # Form-Objekt aus eigenem Form-Typ bilden
        $form = $this->createForm(ArtistFormType::class, $artist);

        # Daten aus dem Formular auslesen
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            # Daten speichern
            $this->em->flush();

            # Weiterleitung zu Liste
            return $this->redirectToRoute('artist_list');
        }

        return $this->render('music/form.music.html.twig', [

            'form' => $form->createView(),
        ]);
    }


    #[Route('/artist/loeschen/{id}', name: 'delete_artist')]
    public function deleteArtist(int $id): Response
    {
        # Artist aus der Datenbank holen
        $artist = $this->em->getRepository(Artist::class)->find($id);

        if (!$artist) {
            throw $this->createNotFoundException();
        }

        # löschen
        $this->em->remove($artist);
        $this->em->flush();

        # Weiterleitung zu Liste
        return $this->redirectToRoute('artist_list');
    }



    #[Route('/new-track', name: 'new_track')]
    public function newTrack(Request $request): Response
    {

        # Form-Objekt aus eigenem Form-Typ bilden
        $form = $this->createForm(TrackFormType::class);

        # Daten aus dem Formular auslesen
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $newEntry = $form->getData();

            # Bezug zu den versendeten Formulardaten herstellen
            $this->em->persist($newEntry);

            # Daten speichern
            $this->em->flush();

            # Weiterleitung zu den Veröffentlichungen des Artist zu dem der Track hinzugefügt wurde
            return $this->redirectToRoute('artist_releases', ['id' => $newEntry->getPublication()->getArtist()->getId()]);
        }

        return $this->render('music/form.music.html.twig', [

            'form' => $form->createView(),
        ]);
    }


    #[Route('/artist/track/bearbeiten/{id}', name: 'edit_track')]
    public function editTrack(Request $request, int $id): Response
    {
        # track aus der Datenbank holen
        $track = $this->em->getRepository(Track::class)->find($id);

        if (!$track) {
            throw $this->createNotFoundException();
        }

        # Form-Objekt aus eigenem Form-Typ bilden
        $form = $this->createForm(TrackFormType::class, $track);

        # Daten aus dem Formular auslesen
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            # Daten speichern
            $this->em->flush();

            # Weiterleitung zu den Veröffentlichungen des Artist
            return $this->redirectToRoute('artist_releases', ['id' => $track->getPublication()->getArtist()->getId()]);
        }

        return $this->render('music/form.music.html.twig', [

            'form' => $form->createView(),
        ]);
    }


    #[Route('/{artist_id}/track/loeschen/{id}', name: 'delete_track')]
    public function deleteTrack(int $id): Response
    {
        # track aus der Datenbank holen
        $track = $this->em->getRepository(Track::class)->find($id);

        if (!$track) {
            throw $this->createNotFoundException();
        }

        # löschen
        $this->em->remove($track);
        $this->em->flush();

        # Weiterleitung zu den Veröffentlichungen des Artist
        return $this->redirectToRoute('artist_releases', ['id' => $track->getPublication()->getArtist()->getId()]);
    }



    #[Route('/new-genre', name: 'new_genre')]
    public function newGenre(Request $request): Response
    {

        # Form-Objekt aus eigenem Form-Typ bilden
        $form = $this->createForm(GenreFormType::class);

        # Daten aus dem Formular auslesen
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $newEntry = $form->getData();

            # Bezug zu den versendeten Formulardaten herstellen
            $this->em->persist($newEntry);

            # Daten speichern
            $this->em->flush();

            # Weiterleitung zu Liste
            return $this->redirectToRoute('artist_list');
        }

        return $this->render('music/form.music.html.twig', [

            'form' => $form->createView(),
        ]);
    }


    #[Route('/search', name: 'search')]
    public function search(Request $request): Response
    {
        $string = $request->query->get('search');

        # Künstler nach Suchbegriff holen
        $artists = $this->em->getRepository(Artist::class)->findArtistLike($string);

        # Suchergebnisse zählen
        $count = count($artists);

        # Veröffentlichungen aus der Datanebank holen
        $publications = $this->em->getRepository(Publication::class)->findBy(['artist' => $artists]);

        $publicationsCount = count($publications);

        return $this->render('music/artist.list.html.twig', [
            'artists' => $artists,
            'count' => $count,
            'publicationsCount' => $publicationsCount
        ]);
    }


}