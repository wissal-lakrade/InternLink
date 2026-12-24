--
-- PostgreSQL database dump
--

\restrict 1vXhnlXiwSVuVbrbcneQMLRYxUTpDt5xaHrEmMgK38QRxgL1w6yIrSruZYH6LKk

-- Dumped from database version 17.10
-- Dumped by pg_dump version 17.10

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET transaction_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: activity_logs; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.activity_logs (
    id_log integer NOT NULL,
    id_user integer,
    action character varying(200) NOT NULL,
    description text,
    adresse_ip character varying(45),
    date_action timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


--
-- Name: activity_logs_id_log_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.activity_logs_id_log_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: activity_logs_id_log_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.activity_logs_id_log_seq OWNED BY public.activity_logs.id_log;


--
-- Name: alumni_profiles; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.alumni_profiles (
    id_alumni integer NOT NULL,
    id_user integer NOT NULL,
    universite character varying(150),
    diplome character varying(150),
    annee_diplomation integer,
    poste_actuel character varying(150),
    entreprise_actuelle character varying(150),
    experience text,
    competences text,
    linkedin character varying(255),
    date_creation timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


--
-- Name: alumni_profiles_id_alumni_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.alumni_profiles_id_alumni_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: alumni_profiles_id_alumni_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.alumni_profiles_id_alumni_seq OWNED BY public.alumni_profiles.id_alumni;


--
-- Name: applications; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.applications (
    id_application integer NOT NULL,
    id_offer integer NOT NULL,
    id_student integer NOT NULL,
    lettre_motivation text,
    cv character varying(255),
    statut character varying(50) DEFAULT 'En attente'::character varying,
    date_candidature timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_application_status CHECK (((statut)::text = ANY ((ARRAY['En attente'::character varying, 'En cours d examen'::character varying, 'Entretien'::character varying, 'Acceptée'::character varying, 'Refusée'::character varying])::text[])))
);


--
-- Name: applications_id_application_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.applications_id_application_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: applications_id_application_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.applications_id_application_seq OWNED BY public.applications.id_application;


--
-- Name: companies; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.companies (
    id_company integer NOT NULL,
    id_user integer NOT NULL,
    nom_entreprise character varying(150) NOT NULL,
    secteur character varying(100),
    description text,
    adresse character varying(255),
    site_web character varying(255),
    logo character varying(255),
    statut_verification character varying(30) DEFAULT 'en_attente'::character varying,
    date_creation timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


--
-- Name: companies_id_company_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.companies_id_company_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: companies_id_company_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.companies_id_company_seq OWNED BY public.companies.id_company;


--
-- Name: internship_offers; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.internship_offers (
    id_offer integer NOT NULL,
    id_author integer NOT NULL,
    id_company integer,
    titre character varying(200) NOT NULL,
    description text NOT NULL,
    type_offre character varying(50) NOT NULL,
    domaine character varying(100),
    lieu character varying(150),
    mode_travail character varying(50),
    nombre_postes integer DEFAULT 1 NOT NULL,
    date_publication timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    date_limite date,
    statut character varying(50) DEFAULT 'En attente'::character varying,
    source_type character varying(20) DEFAULT 'Entreprise'::character varying,
    places_occupees integer DEFAULT 0 NOT NULL,
    date_modification timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_nombre_postes CHECK ((nombre_postes > 0)),
    CONSTRAINT chk_type_offre CHECK (((type_offre)::text = ANY ((ARRAY['Stage'::character varying, 'Emploi'::character varying])::text[]))),
    CONSTRAINT internship_offers_check CHECK (((places_occupees >= 0) AND (places_occupees <= nombre_postes))),
    CONSTRAINT internship_offers_source_type_check CHECK (((source_type)::text = ANY ((ARRAY['Entreprise'::character varying, 'Laureat'::character varying])::text[])))
);


--
-- Name: internship_offers_id_offer_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.internship_offers_id_offer_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: internship_offers_id_offer_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.internship_offers_id_offer_seq OWNED BY public.internship_offers.id_offer;


--
-- Name: internship_reports; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.internship_reports (
    id_report integer NOT NULL,
    id_internship integer NOT NULL,
    titre character varying(200),
    fichier_rapport character varying(255) NOT NULL,
    commentaire text,
    date_depot timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    statut character varying(50) DEFAULT 'En attente'::character varying
);


--
-- Name: internship_reports_id_report_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.internship_reports_id_report_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: internship_reports_id_report_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.internship_reports_id_report_seq OWNED BY public.internship_reports.id_report;


--
-- Name: internships; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.internships (
    id_internship integer NOT NULL,
    id_application integer NOT NULL,
    id_coordinator integer,
    date_debut date NOT NULL,
    date_fin date NOT NULL,
    statut character varying(50) DEFAULT 'En cours'::character varying,
    date_validation timestamp without time zone,
    commentaire text,
    CONSTRAINT chk_internship_dates CHECK ((date_fin >= date_debut))
);


--
-- Name: internships_id_internship_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.internships_id_internship_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: internships_id_internship_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.internships_id_internship_seq OWNED BY public.internships.id_internship;


--
-- Name: interviews; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.interviews (
    id_interview integer NOT NULL,
    id_application integer NOT NULL,
    date_entretien timestamp without time zone NOT NULL,
    lieu character varying(200),
    type_entretien character varying(50),
    lien_visioconference character varying(255),
    statut character varying(50) DEFAULT 'Planifié'::character varying,
    commentaire text,
    date_creation timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


--
-- Name: interviews_id_interview_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.interviews_id_interview_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: interviews_id_interview_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.interviews_id_interview_seq OWNED BY public.interviews.id_interview;


--
-- Name: mentorship; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.mentorship (
    id_mentorship integer NOT NULL,
    id_student integer NOT NULL,
    id_alumni integer NOT NULL,
    message text,
    statut character varying(50) DEFAULT 'En attente'::character varying,
    date_demande timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


--
-- Name: mentorship_id_mentorship_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.mentorship_id_mentorship_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: mentorship_id_mentorship_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.mentorship_id_mentorship_seq OWNED BY public.mentorship.id_mentorship;


--
-- Name: notifications; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.notifications (
    id_notification integer NOT NULL,
    id_user integer NOT NULL,
    titre character varying(200) NOT NULL,
    message text NOT NULL,
    type_notification character varying(100),
    est_lue boolean DEFAULT false,
    date_creation timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


--
-- Name: notifications_id_notification_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.notifications_id_notification_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: notifications_id_notification_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.notifications_id_notification_seq OWNED BY public.notifications.id_notification;


--
-- Name: recommendations; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.recommendations (
    id_recommendation integer NOT NULL,
    id_alumni integer NOT NULL,
    id_student integer NOT NULL,
    contenu text NOT NULL,
    date_recommendation timestamp without time zone DEFAULT CURRENT_TIMESTAMP,
    statut character varying(50) DEFAULT 'En attente'::character varying
);


--
-- Name: recommendations_id_recommendation_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.recommendations_id_recommendation_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: recommendations_id_recommendation_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.recommendations_id_recommendation_seq OWNED BY public.recommendations.id_recommendation;


--
-- Name: roles; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.roles (
    id_role integer NOT NULL,
    nom_role character varying(50) NOT NULL
);


--
-- Name: roles_id_role_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.roles_id_role_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: roles_id_role_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.roles_id_role_seq OWNED BY public.roles.id_role;


--
-- Name: student_profiles; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.student_profiles (
    id_student integer NOT NULL,
    id_user integer NOT NULL,
    filiere character varying(150),
    niveau_etude character varying(100),
    universite character varying(150),
    competences text,
    cv character varying(255),
    date_creation timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


--
-- Name: student_profiles_id_student_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.student_profiles_id_student_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: student_profiles_id_student_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.student_profiles_id_student_seq OWNED BY public.student_profiles.id_student;


--
-- Name: users; Type: TABLE; Schema: public; Owner: -
--

CREATE TABLE public.users (
    id_user integer NOT NULL,
    nom character varying(100) NOT NULL,
    prenom character varying(100) NOT NULL,
    email character varying(150) NOT NULL,
    mot_de_passe character varying(255) NOT NULL,
    telephone character varying(20),
    id_role integer NOT NULL,
    statut character varying(20) DEFAULT 'actif'::character varying,
    date_creation timestamp without time zone DEFAULT CURRENT_TIMESTAMP
);


--
-- Name: users_id_user_seq; Type: SEQUENCE; Schema: public; Owner: -
--

CREATE SEQUENCE public.users_id_user_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


--
-- Name: users_id_user_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: -
--

ALTER SEQUENCE public.users_id_user_seq OWNED BY public.users.id_user;


--
-- Name: activity_logs id_log; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.activity_logs ALTER COLUMN id_log SET DEFAULT nextval('public.activity_logs_id_log_seq'::regclass);


--
-- Name: alumni_profiles id_alumni; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.alumni_profiles ALTER COLUMN id_alumni SET DEFAULT nextval('public.alumni_profiles_id_alumni_seq'::regclass);


--
-- Name: applications id_application; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.applications ALTER COLUMN id_application SET DEFAULT nextval('public.applications_id_application_seq'::regclass);


--
-- Name: companies id_company; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.companies ALTER COLUMN id_company SET DEFAULT nextval('public.companies_id_company_seq'::regclass);


--
-- Name: internship_offers id_offer; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.internship_offers ALTER COLUMN id_offer SET DEFAULT nextval('public.internship_offers_id_offer_seq'::regclass);


--
-- Name: internship_reports id_report; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.internship_reports ALTER COLUMN id_report SET DEFAULT nextval('public.internship_reports_id_report_seq'::regclass);


--
-- Name: internships id_internship; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.internships ALTER COLUMN id_internship SET DEFAULT nextval('public.internships_id_internship_seq'::regclass);


--
-- Name: interviews id_interview; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.interviews ALTER COLUMN id_interview SET DEFAULT nextval('public.interviews_id_interview_seq'::regclass);


--
-- Name: mentorship id_mentorship; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.mentorship ALTER COLUMN id_mentorship SET DEFAULT nextval('public.mentorship_id_mentorship_seq'::regclass);


--
-- Name: notifications id_notification; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.notifications ALTER COLUMN id_notification SET DEFAULT nextval('public.notifications_id_notification_seq'::regclass);


--
-- Name: recommendations id_recommendation; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.recommendations ALTER COLUMN id_recommendation SET DEFAULT nextval('public.recommendations_id_recommendation_seq'::regclass);


--
-- Name: roles id_role; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.roles ALTER COLUMN id_role SET DEFAULT nextval('public.roles_id_role_seq'::regclass);


--
-- Name: student_profiles id_student; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.student_profiles ALTER COLUMN id_student SET DEFAULT nextval('public.student_profiles_id_student_seq'::regclass);


--
-- Name: users id_user; Type: DEFAULT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users ALTER COLUMN id_user SET DEFAULT nextval('public.users_id_user_seq'::regclass);


--
-- Name: activity_logs activity_logs_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.activity_logs
    ADD CONSTRAINT activity_logs_pkey PRIMARY KEY (id_log);


--
-- Name: alumni_profiles alumni_profiles_id_user_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.alumni_profiles
    ADD CONSTRAINT alumni_profiles_id_user_key UNIQUE (id_user);


--
-- Name: alumni_profiles alumni_profiles_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.alumni_profiles
    ADD CONSTRAINT alumni_profiles_pkey PRIMARY KEY (id_alumni);


--
-- Name: applications applications_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.applications
    ADD CONSTRAINT applications_pkey PRIMARY KEY (id_application);


--
-- Name: companies companies_id_user_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.companies
    ADD CONSTRAINT companies_id_user_key UNIQUE (id_user);


--
-- Name: companies companies_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.companies
    ADD CONSTRAINT companies_pkey PRIMARY KEY (id_company);


--
-- Name: internship_offers internship_offers_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.internship_offers
    ADD CONSTRAINT internship_offers_pkey PRIMARY KEY (id_offer);


--
-- Name: internship_reports internship_reports_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.internship_reports
    ADD CONSTRAINT internship_reports_pkey PRIMARY KEY (id_report);


--
-- Name: internships internships_id_application_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.internships
    ADD CONSTRAINT internships_id_application_key UNIQUE (id_application);


--
-- Name: internships internships_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.internships
    ADD CONSTRAINT internships_pkey PRIMARY KEY (id_internship);


--
-- Name: interviews interviews_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.interviews
    ADD CONSTRAINT interviews_pkey PRIMARY KEY (id_interview);


--
-- Name: mentorship mentorship_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.mentorship
    ADD CONSTRAINT mentorship_pkey PRIMARY KEY (id_mentorship);


--
-- Name: notifications notifications_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.notifications
    ADD CONSTRAINT notifications_pkey PRIMARY KEY (id_notification);


--
-- Name: recommendations recommendations_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.recommendations
    ADD CONSTRAINT recommendations_pkey PRIMARY KEY (id_recommendation);


--
-- Name: roles roles_nom_role_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.roles
    ADD CONSTRAINT roles_nom_role_key UNIQUE (nom_role);


--
-- Name: roles roles_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.roles
    ADD CONSTRAINT roles_pkey PRIMARY KEY (id_role);


--
-- Name: student_profiles student_profiles_id_user_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.student_profiles
    ADD CONSTRAINT student_profiles_id_user_key UNIQUE (id_user);


--
-- Name: student_profiles student_profiles_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.student_profiles
    ADD CONSTRAINT student_profiles_pkey PRIMARY KEY (id_student);


--
-- Name: applications uq_application; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.applications
    ADD CONSTRAINT uq_application UNIQUE (id_offer, id_student);


--
-- Name: users users_email_key; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_email_key UNIQUE (email);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id_user);


--
-- Name: companies companies_id_user_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.companies
    ADD CONSTRAINT companies_id_user_fkey FOREIGN KEY (id_user) REFERENCES public.users(id_user);


--
-- Name: alumni_profiles fk_alumni_user; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.alumni_profiles
    ADD CONSTRAINT fk_alumni_user FOREIGN KEY (id_user) REFERENCES public.users(id_user);


--
-- Name: applications fk_application_offer; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.applications
    ADD CONSTRAINT fk_application_offer FOREIGN KEY (id_offer) REFERENCES public.internship_offers(id_offer);


--
-- Name: applications fk_application_student; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.applications
    ADD CONSTRAINT fk_application_student FOREIGN KEY (id_student) REFERENCES public.student_profiles(id_student);


--
-- Name: internships fk_internship_application; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.internships
    ADD CONSTRAINT fk_internship_application FOREIGN KEY (id_application) REFERENCES public.applications(id_application);


--
-- Name: internships fk_internship_coordinator; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.internships
    ADD CONSTRAINT fk_internship_coordinator FOREIGN KEY (id_coordinator) REFERENCES public.users(id_user);


--
-- Name: interviews fk_interview_application; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.interviews
    ADD CONSTRAINT fk_interview_application FOREIGN KEY (id_application) REFERENCES public.applications(id_application);


--
-- Name: activity_logs fk_log_user; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.activity_logs
    ADD CONSTRAINT fk_log_user FOREIGN KEY (id_user) REFERENCES public.users(id_user);


--
-- Name: mentorship fk_mentorship_alumni; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.mentorship
    ADD CONSTRAINT fk_mentorship_alumni FOREIGN KEY (id_alumni) REFERENCES public.alumni_profiles(id_alumni);


--
-- Name: mentorship fk_mentorship_student; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.mentorship
    ADD CONSTRAINT fk_mentorship_student FOREIGN KEY (id_student) REFERENCES public.student_profiles(id_student);


--
-- Name: notifications fk_notification_user; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.notifications
    ADD CONSTRAINT fk_notification_user FOREIGN KEY (id_user) REFERENCES public.users(id_user);


--
-- Name: internship_offers fk_offer_author; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.internship_offers
    ADD CONSTRAINT fk_offer_author FOREIGN KEY (id_author) REFERENCES public.users(id_user);


--
-- Name: internship_offers fk_offer_company; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.internship_offers
    ADD CONSTRAINT fk_offer_company FOREIGN KEY (id_company) REFERENCES public.companies(id_company);


--
-- Name: recommendations fk_recommendation_alumni; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.recommendations
    ADD CONSTRAINT fk_recommendation_alumni FOREIGN KEY (id_alumni) REFERENCES public.alumni_profiles(id_alumni);


--
-- Name: recommendations fk_recommendation_student; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.recommendations
    ADD CONSTRAINT fk_recommendation_student FOREIGN KEY (id_student) REFERENCES public.student_profiles(id_student);


--
-- Name: internship_reports fk_report_internship; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.internship_reports
    ADD CONSTRAINT fk_report_internship FOREIGN KEY (id_internship) REFERENCES public.internships(id_internship);


--
-- Name: student_profiles student_profiles_id_user_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.student_profiles
    ADD CONSTRAINT student_profiles_id_user_fkey FOREIGN KEY (id_user) REFERENCES public.users(id_user);


--
-- Name: users users_id_role_fkey; Type: FK CONSTRAINT; Schema: public; Owner: -
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_id_role_fkey FOREIGN KEY (id_role) REFERENCES public.roles(id_role);


--
-- PostgreSQL database dump complete
--

\unrestrict 1vXhnlXiwSVuVbrbcneQMLRYxUTpDt5xaHrEmMgK38QRxgL1w6yIrSruZYH6LKk

