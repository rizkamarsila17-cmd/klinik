import { useEffect, useState } from 'react';
import { IonIcon, IonButton, IonSpinner } from '@ionic/react';
import { refreshOutline, timeOutline } from 'ionicons/icons';

const API_URL = 'http://192.168.1.44:8000/api';

interface DataAntrian {
  no_antrian: string;
  no_urut: number;
  tanggal: string;
  status: string;
  jenis_pasien: string;
  biaya_konsultasi: number;
  poli?: {
    nama: string;
    kode: string;
  };
}

const LihatAntrianPasien: React.FC = () => {
  const [antrian, setAntrian] = useState<DataAntrian | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  const ambilData = async () => {
    setLoading(true);
    setError('');

    const token = localStorage.getItem('pasien_token');

    try {
      const response = await fetch(`${API_URL}/pasien/antrian-saya`, {
        headers: {
          Accept: 'application/json',
          Authorization: `Bearer ${token}`,
        },
      });

      const data = await response.json();

      if (!response.ok) {
        throw new Error(data.message || 'Gagal mengambil data antrian.');
      }

      setAntrian(data.antrian);
    } catch (err: any) {
      setError(err.message || 'Gagal menghubungi server.');
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    ambilData();
  }, []);

  const formatTanggal = (tanggal: string) => {
    return new Date(tanggal).toLocaleDateString('id-ID', {
      weekday: 'long',
      day: 'numeric',
      month: 'long',
      year: 'numeric',
    });
  };

  return (
    <div className="pasien-home">
      <div className="pasien-header">
        <div>
          <p className="pasien-greeting">Pelayanan Klinik</p>
          <h1>Lihat Antrian</h1>
        </div>
      </div>

      {loading ? (
        <div className="pasien-menu-card">
          <IonSpinner />
          <p>Memuat data antrian...</p>
        </div>
      ) : error ? (
        <div className="pasien-menu-card">
          <p className="login-error">{error}</p>
          <IonButton expand="block" onClick={ambilData}>
            <IonIcon icon={refreshOutline} slot="start" />
            Coba Lagi
          </IonButton>
        </div>
      ) : !antrian ? (
        <div className="pasien-menu-card">
          <div className="pasien-menu-icon">
            <IonIcon icon={timeOutline} />
          </div>
          <h3>Belum Ada Antrian</h3>
          <p>Anda belum mengambil antrian hari ini.</p>
        </div>
      ) : (
        <div className="pasien-menu-card antrian-card">
          <div className="antrian-form">
            <div style={{ textAlign: 'center', padding: '10px 0 20px' }}>
              <p className="pasien-greeting">Nomor Antrian Anda</p>
              <h1 style={{ fontSize: '42px', color: '#0B3B36' }}>
                {antrian.no_antrian}
              </h1>
              <p>{antrian.poli?.nama || 'Poli'}</p>
            </div>

            <div className="antrian-rincian">
              <div>
                <span>Nomor Urut</span>
                <strong>{antrian.no_urut}</strong>
              </div>

              <div>
                <span>Tanggal</span>
                <strong>{formatTanggal(antrian.tanggal)}</strong>
              </div>

              <div>
                <span>Poli Tujuan</span>
                <strong>{antrian.poli?.nama || '-'}</strong>
              </div>

              <div>
                <span>Jenis Pasien</span>
                <strong>
                  {antrian.jenis_pasien?.toUpperCase()}
                </strong>
              </div>

              <div>
                <span>Status Antrian</span>
                <strong>{antrian.status?.replace(/_/g, ' ').toUpperCase()}</strong>
              </div>

              <div className="antrian-biaya">
                <span>Biaya Konsultasi</span>
                <strong>
                  {new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    maximumFractionDigits: 0,
                  }).format(antrian.biaya_konsultasi)}
                </strong>
              </div>
            </div>

            <IonButton
                expand="block"
                fill="solid"
                color="success"
                className="antrian-submit"
                onClick={ambilData}
            >
            <IonIcon icon={refreshOutline} slot="start" />
                PERBARUI ANTRIAN
            </IonButton>
          </div>
        </div>
      )}
    </div>
  );
};

export default LihatAntrianPasien;