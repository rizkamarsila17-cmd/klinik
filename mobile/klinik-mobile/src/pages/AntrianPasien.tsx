
import { useEffect, useState } from 'react';
import { IonIcon, IonButton } from '@ionic/react';
import { calendarOutline } from 'ionicons/icons';

const API_URL = 'http://192.168.1.44:8000/api';

interface Poli {
  id_poli: number;
  kode: string;
  nama: string;
  biaya_konsultasi: number;
}

interface DataPasien {
  nama?: string;
  no_rm?: string;
}

const AntrianPasien: React.FC = () => {
  const [daftarPoli, setDaftarPoli] = useState<Poli[]>([]);
  const [idPoli, setIdPoli] = useState<number | null>(null);
  const [jenis, setJenis] = useState<'umum' | 'bpjs'>('umum');
  const [loading, setLoading] = useState(false);
  const [memuatPoli, setMemuatPoli] = useState(true);
  const [error, setError] = useState('');
  const [pasien, setPasien] = useState<DataPasien>({});
  const [hasilAntrian, setHasilAntrian] = useState<any>(null);

  useEffect(() => {
    const data = localStorage.getItem('pasien_data');

    if (data) {
      setPasien(JSON.parse(data));
    }

    const token = localStorage.getItem('pasien_token');

    fetch(`${API_URL}/pasien/poli`, {
      headers: {
        Accept: 'application/json',
        Authorization: `Bearer ${token}`,
      },
    })
      .then(async (response) => {
        const data = await response.json();

        if (!response.ok) {
          throw new Error(data.message || 'Gagal mengambil data poli.');
        }

        setDaftarPoli(data.poli || []);

        if (data.poli?.length > 0) {
          setIdPoli(data.poli[0].id_poli);
        }
      })
      .catch((err) => {
        setError(err.message || 'Tidak dapat terhubung ke server.');
      })
      .finally(() => {
        setMemuatPoli(false);
      });
  }, []);

  const poliDipilih = daftarPoli.find(
    (poli) => poli.id_poli === idPoli
  );

  const biayaKonsultasi =
    jenis === 'bpjs'
      ? 0
      : poliDipilih?.biaya_konsultasi || 0;

  const formatRupiah = (angka: number) =>
    new Intl.NumberFormat('id-ID', {
      style: 'currency',
      currency: 'IDR',
      maximumFractionDigits: 0,
    }).format(angka);

  const buatAntrian = async () => {
    const token = localStorage.getItem('pasien_token');

    if (!token || !idPoli) {
      setError('Silakan login kembali atau pilih poli.');
      return;
    }

    setLoading(true);
    setError('');

    try {
      const response = await fetch(`${API_URL}/pasien/antrian`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
          Authorization: `Bearer ${token}`,
        },
        body: JSON.stringify({
          id_poli: idPoli,
          jenis_pasien: jenis,
        }),
      });

      const data = await response.json();

      if (!response.ok) {
        throw new Error(
          data.message || 'Gagal membuat antrian.'
        );
      }

      setHasilAntrian(data.antrian);
      alert(data.message || 'Antrian berhasil dibuat!');
    } catch (err: any) {
      setError(err.message || 'Tidak dapat terhubung ke server.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="pasien-home">
      <div className="pasien-header">
        <div>
          <p className="pasien-greeting">Pelayanan Klinik</p>
          <h1>Buat Antrian</h1>
        </div>
      </div>

      {hasilAntrian ? (
        <div className="pasien-menu-card antrian-card">
          <div className="antrian-form">
            <h2>Antrian Berhasil Dibuat!</h2>

            <div className="antrian-rincian">
              <div>
                <span>Nomor Antrian</span>
                <strong>{hasilAntrian.no_antrian}</strong>
              </div>

              <div>
                <span>Pasien</span>
                <strong>{pasien.nama || '-'}</strong>
              </div>

              <div>
                <span>Poli Tujuan</span>
                <strong>{poliDipilih?.nama || '-'}</strong>
              </div>

              <div>
                <span>Jenis Pasien</span>
                <strong>
                  {jenis === 'bpjs' ? 'BPJS' : 'Umum'}
                </strong>
              </div>

              <div>
                <span>Status</span>
                <strong>{hasilAntrian.status}</strong>
              </div>

              <div className="antrian-biaya">
                <span>Biaya Konsultasi</span>
                <strong>
                  {formatRupiah(hasilAntrian.biaya_konsultasi)}
                </strong>
              </div>
            </div>

            <IonButton
              expand="block"
              className="antrian-submit"
              onClick={() => setHasilAntrian(null)}
            >
              Buat Antrian Baru
            </IonButton>
          </div>
        </div>
      ) : (
        <div className="pasien-menu-card antrian-card">
          <div className="antrian-form">
            <label>Pasien</label>
            <div className="antrian-pasien-info">
              {pasien.nama || 'Pasien yang sedang login'}
              {pasien.no_rm && ` (${pasien.no_rm})`}
            </div>

            <label>Pilih Poli</label>
            <div className="antrian-pilihan">
              {memuatPoli ? (
                <p>Memuat data poli...</p>
              ) : daftarPoli.length > 0 ? (
                daftarPoli.map((poli) => (
                  <button
                    key={poli.id_poli}
                    className={idPoli === poli.id_poli ? 'selected' : ''}
                    onClick={() => setIdPoli(poli.id_poli)}
                  >
                    {poli.nama}
                  </button>
                ))
              ) : (
                <p>Data poli tidak tersedia.</p>
              )}
            </div>

            <label>Jenis Pasien</label>
            <div className="antrian-pilihan">
              <button
                className={jenis === 'umum' ? 'selected' : ''}
                onClick={() => setJenis('umum')}
              >
                Umum
              </button>

              <button
                className={jenis === 'bpjs' ? 'selected' : ''}
                onClick={() => setJenis('bpjs')}
              >
                BPJS
              </button>
            </div>

            <div className="antrian-rincian">
              <div>
                <span>Poli Tujuan</span>
                <strong>{poliDipilih?.nama || '-'}</strong>
              </div>

              <div>
                <span>Jenis Pasien</span>
                <strong>
                  {jenis === 'bpjs' ? 'BPJS' : 'Umum'}
                </strong>
              </div>

              <div className="antrian-biaya">
                <span>Biaya Konsultasi</span>
                <strong>{formatRupiah(biayaKonsultasi)}</strong>
              </div>
            </div>

            {error && (
              <p className="login-error">{error}</p>
            )}

            <IonButton
              expand="block"
              className="antrian-submit"
              disabled={loading || memuatPoli || !idPoli}
              onClick={buatAntrian}
            >
              <IonIcon icon={calendarOutline} slot="start" />
              {loading ? 'MEMBUAT ANTRIAN...' : 'BUAT ANTRIAN'}
            </IonButton>
          </div>
        </div>
      )}
    </div>
  );
};

export default AntrianPasien;
