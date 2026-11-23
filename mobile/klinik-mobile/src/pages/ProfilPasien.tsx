import { useState } from 'react';
import { IonIcon } from '@ionic/react';
import {
  personCircleOutline,
  idCardOutline,
  lockClosedOutline,
  logOutOutline,
  chevronForwardOutline,
  arrowBackOutline,
} from 'ionicons/icons';

interface ProfilPasienProps {
  onBack: () => void;
  onLogout: () => void;
}

interface DataPasien {
  id_pasien?: number;
  no_rm?: string;
  nama?: string;
  nik?: string;
  jenis_kelamin?: string;
  tgl_lahir?: string;
  alamat?: string;
  telepon?: string;
}

const ProfilPasien: React.FC<ProfilPasienProps> = ({
  onBack,
  onLogout,
}) => {
  const [showInformasi, setShowInformasi] = useState(false);
  const [showPassword, setShowPassword] = useState(false);

  const [passwordLama, setPasswordLama] = useState('');
  const [passwordBaru, setPasswordBaru] = useState('');
  const [konfirmasiPassword, setKonfirmasiPassword] = useState('');

  const pasien: DataPasien = JSON.parse(
    localStorage.getItem('pasien_data') || '{}'
  );

  const formatTanggal = (tanggal?: string) => {
    if (!tanggal) return '-';

    const date = new Date(tanggal);

    if (isNaN(date.getTime())) return tanggal;

    return date.toLocaleDateString('id-ID', {
      day: 'numeric',
      month: 'long',
      year: 'numeric',
    });
  };

  const formatJenisKelamin = (jk?: string) => {
    if (jk === 'L') return 'Laki-laki';
    if (jk === 'P') return 'Perempuan';
    return jk || '-';
  };

  const handleGantiPassword = (e: React.FormEvent) => {
    e.preventDefault();

    if (passwordBaru.length < 8) {
      alert('Password baru minimal 8 karakter.');
      return;
    }

    if (passwordBaru !== konfirmasiPassword) {
      alert('Konfirmasi password tidak sama.');
      return;
    }

    alert('Form berhasil divalidasi. Pengubahan password akan disambungkan ke Laravel.');

    setPasswordLama('');
    setPasswordBaru('');
    setKonfirmasiPassword('');
  };

  const handleBack = () => {
    if (showInformasi || showPassword) {
      setShowInformasi(false);
      setShowPassword(false);
    } else {
      onBack();
    }
  };

  const handleLogout = () => {
    const yakin = window.confirm('Apakah Anda yakin ingin keluar dari akun?');

    if (yakin) {
      onLogout();
    }
  };

  return (
    <div className="pasien-home">

      <div className="profil-header">
        <button
          className="profil-back-button"
          onClick={handleBack}
        >
          <IonIcon icon={arrowBackOutline} />
        </button>

        <div>
          <p className="pasien-greeting">Akun Saya</p>
          <h1>
            {showInformasi
              ? 'Informasi Pasien'
              : showPassword
                ? 'Ganti Password'
                : 'Profil Pasien'}
          </h1>
        </div>
      </div>

      {showInformasi ? (
        <div className="profil-menu">
          <div className="profil-info-item">
            <span>Nomor Rekam Medis</span>
            <strong>{pasien.no_rm || '-'}</strong>
          </div>

          <div className="profil-info-item">
            <span>Nama Lengkap</span>
            <strong>{pasien.nama || '-'}</strong>
          </div>

          <div className="profil-info-item">
            <span>NIK</span>
            <strong>{pasien.nik || '-'}</strong>
          </div>

          <div className="profil-info-item">
            <span>Jenis Kelamin</span>
            <strong>{formatJenisKelamin(pasien.jenis_kelamin)}</strong>
          </div>

          <div className="profil-info-item">
            <span>Tanggal Lahir</span>
            <strong>{formatTanggal(pasien.tgl_lahir)}</strong>
          </div>

          <div className="profil-info-item">
            <span>Alamat</span>
            <strong>{pasien.alamat || '-'}</strong>
          </div>

          <div className="profil-info-item">
            <span>Nomor Telepon</span>
            <strong>{pasien.telepon || '-'}</strong>
          </div>
        </div>
      ) : showPassword ? (
        <form
          className="profil-menu profil-password-form"
          onSubmit={handleGantiPassword}
        >
          <div className="profil-password-info">
            <IonIcon icon={lockClosedOutline} />
            <p>Gunakan password yang kuat dan mudah Anda ingat.</p>
          </div>

          <div className="profil-password-field">
            <label>Password Lama</label>
            <input
              type="password"
              value={passwordLama}
              onChange={(e) => setPasswordLama(e.target.value)}
              placeholder="Masukkan password lama"
              required
            />
          </div>

          <div className="profil-password-field">
            <label>Password Baru</label>
            <input
              type="password"
              value={passwordBaru}
              onChange={(e) => setPasswordBaru(e.target.value)}
              placeholder="Masukkan password baru"
              minLength={8}
              required
            />
          </div>

          <div className="profil-password-field">
            <label>Konfirmasi Password Baru</label>
            <input
              type="password"
              value={konfirmasiPassword}
              onChange={(e) => setKonfirmasiPassword(e.target.value)}
              placeholder="Ulangi password baru"
              minLength={8}
              required
            />
          </div>

          <button
            type="submit"
            className="profil-password-submit"
          >
            Simpan Password
          </button>
        </form>
      ) : (
        <>
          <div className="profil-card">
            <div className="profil-avatar">
              <IonIcon icon={personCircleOutline} />
            </div>

            <h2>{pasien.nama || 'Pasien'}</h2>
            <p>{pasien.no_rm || 'Data akun pasien'}</p>
          </div>

          <div className="profil-menu">

            <button
              className="profil-menu-item"
              onClick={() => setShowInformasi(true)}
            >
              <IonIcon
                icon={idCardOutline}
                className="profil-menu-icon"
              />

              <div className="profil-menu-text">
                <h3>Informasi Pasien</h3>
                <p>Nomor RM dan data identitas</p>
              </div>

              <IonIcon
                icon={chevronForwardOutline}
                className="profil-arrow"
              />
            </button>

            <button
              className="profil-menu-item"
              onClick={() => setShowPassword(true)}
            >
              <IonIcon
                icon={lockClosedOutline}
                className="profil-menu-icon"
              />

              <div className="profil-menu-text">
                <h3>Ganti Password</h3>
                <p>Ubah password akun Anda</p>
              </div>

              <IonIcon
                icon={chevronForwardOutline}
                className="profil-arrow"
              />
            </button>

            <button
              className="profil-menu-item profil-logout"
              onClick={handleLogout}
            >
              <IonIcon
                icon={logOutOutline}
                className="profil-menu-icon"
              />

              <div className="profil-menu-text">
                <h3>Keluar</h3>
                <p>Logout dari akun pasien</p>
              </div>

              <IonIcon
                icon={chevronForwardOutline}
                className="profil-arrow"
              />
            </button>

          </div>
        </>
      )}

    </div>
  );
};

export default ProfilPasien;