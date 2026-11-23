import { IonIcon } from '@ionic/react';
import {
  documentTextOutline,
  calendarOutline,
  receiptOutline,
  timeOutline,
} from 'ionicons/icons';

const RiwayatPasien: React.FC = () => {
  return (
    <div className="pasien-home">

      <div className="pasien-header">
        <div>
          <p className="pasien-greeting">Informasi Kunjungan</p>
          <h1>Riwayat Saya</h1>
        </div>
      </div>

      {/* RIWAYAT KUNJUNGAN */}
      <div className="riwayat-section">

        <div className="riwayat-section-header">
          <div className="riwayat-section-icon">
            <IonIcon icon={calendarOutline} />
          </div>

          <div>
            <h3>Riwayat Kunjungan</h3>
            <p>Catatan pelayanan kesehatan Anda</p>
          </div>
        </div>

        <div className="riwayat-empty">
          <IonIcon icon={timeOutline} />

          <h4>Belum Ada Riwayat</h4>

          <p>
            Riwayat kunjungan Anda akan muncul
            setelah selesai melakukan pemeriksaan
            di klinik.
          </p>
        </div>

      </div>

      {/* STRUK PEMBAYARAN */}
      <div className="riwayat-section">

        <div className="riwayat-section-header">
          <div className="riwayat-section-icon">
            <IonIcon icon={receiptOutline} />
          </div>

          <div>
            <h3>Struk Pembayaran</h3>
            <p>Bukti pembayaran kunjungan</p>
          </div>
        </div>

        <div className="riwayat-empty">
          <IonIcon icon={documentTextOutline} />

          <h4>Belum Ada Struk</h4>

          <p>
            Struk pembayaran akan tersedia
            setelah transaksi kunjungan selesai.
          </p>
        </div>

      </div>

    </div>
  );
};

export default RiwayatPasien;