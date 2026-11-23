import { useState } from 'react';
import {
  IonPage,
  IonContent,
  IonIcon,
} from '@ionic/react';

import {
  personCircleOutline,
  calendarOutline,
  timeOutline,
  documentTextOutline,
  chevronForwardOutline,
} from 'ionicons/icons';

import BottomNav from '../components/BottomNav';
import AntrianPasien from './AntrianPasien';
import RiwayatPasien from './RiwayatPasien';
import ProfilPasien from './ProfilPasien';

import './HomePasien.css';

type TabName = 'home' | 'ambil' | 'lihat' | 'riwayat';

const HomePasien: React.FC = () => {
  const [activeTab, setActiveTab] = useState<TabName>('home');
  const [showProfil, setShowProfil] = useState(false);

  const handleLogout = () => {
    setShowProfil(false);
    setActiveTab('home');
    window.location.href = '/login';
  };

  return (
    <IonPage>
      <IonContent fullscreen>
        <div className="pasien-home">

          {showProfil ? (
            <ProfilPasien
              onBack={() => setShowProfil(false)}
              onLogout={handleLogout}
            />
          ) : activeTab === 'home' ? (
            <>
              <header className="pasien-header">
                <div>
                  <p className="pasien-greeting">Selamat datang,</p>
                  <h1>Pasien Klinik</h1>
                </div>

                <button
                  className="pasien-profile-button"
                  onClick={() => setShowProfil(true)}
                >
                  <IonIcon
                    icon={personCircleOutline}
                    className="pasien-profile"
                  />
                </button>
              </header>

              <section className="pasien-banner">
                <div className="pasien-banner-content">
                  <span className="pasien-banner-label">
                    KLINIK PRATAMA SEHAT
                  </span>

                  <h2>
                    Pelayanan kesehatan
                    <br />
                    untuk Anda.
                  </h2>

                  <p>
                    Mudah mengakses layanan klinik
                    kapan pun dibutuhkan.
                  </p>
                </div>
              </section>

              <h2 className="pasien-section-title">
                Menu Utama
              </h2>

              <div className="pasien-menu">

                <button
                  className="pasien-menu-card"
                  onClick={() => setActiveTab('ambil')}
                >
                  <div className="pasien-menu-icon">
                    <IonIcon icon={calendarOutline} />
                  </div>

                  <div className="pasien-menu-text">
                    <h3>Ambil Antrian</h3>
                    <p>Daftar antrian kunjungan</p>
                  </div>

                  <IonIcon
                    icon={chevronForwardOutline}
                    className="pasien-menu-arrow"
                  />
                </button>

                <button
                  className="pasien-menu-card"
                  onClick={() => setActiveTab('lihat')}
                >
                  <div className="pasien-menu-icon">
                    <IonIcon icon={timeOutline} />
                  </div>

                  <div className="pasien-menu-text">
                    <h3>Lihat Antrian</h3>
                    <p>Pantau status antrian Anda</p>
                  </div>

                  <IonIcon
                    icon={chevronForwardOutline}
                    className="pasien-menu-arrow"
                  />
                </button>

                <button
                  className="pasien-menu-card"
                  onClick={() => setActiveTab('riwayat')}
                >
                  <div className="pasien-menu-icon">
                    <IonIcon icon={documentTextOutline} />
                  </div>

                  <div className="pasien-menu-text">
                    <h3>Riwayat Kunjungan</h3>
                    <p>Lihat riwayat pemeriksaan</p>
                  </div>

                  <IonIcon
                    icon={chevronForwardOutline}
                    className="pasien-menu-arrow"
                  />
                </button>

              </div>
            </>
          ) : activeTab === 'ambil' ? (
            <AntrianPasien />
          ) : activeTab === 'lihat' ? (
            <div className="pasien-menu-card">
              <div className="pasien-menu-text">
                <h3>Lihat Antrian</h3>
                <p>Halaman pemantauan antrian pasien.</p>
              </div>
            </div>
          ) : (
            <RiwayatPasien />
          )}

        </div>
      </IonContent>

      <BottomNav
        activeTab={
          activeTab === 'ambil' || activeTab === 'lihat'
            ? 'antrian'
            : activeTab === 'riwayat'
              ? 'riwayat'
              : 'home'
        }
        onTabChange={(tab) => {
          setActiveTab(tab === 'antrian' ? 'ambil' : tab);
          setShowProfil(false);
        }}
      />
    </IonPage>
  );
};

export default HomePasien;