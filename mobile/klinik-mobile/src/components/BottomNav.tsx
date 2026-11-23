
import {
  IonFooter,
  IonToolbar,
  IonButton,
  IonIcon,
} from '@ionic/react';

import {
  homeOutline,
  timeOutline,
  documentTextOutline,
} from 'ionicons/icons';

import './BottomNav.css';

type TabName = 'home' | 'antrian' | 'riwayat';

interface BottomNavProps {
  activeTab: TabName;
  onTabChange: (tab: TabName) => void;
}

const BottomNav: React.FC<BottomNavProps> = ({
  activeTab,
  onTabChange,
}) => {
  const tabs = [
    {
      id: 'home' as TabName,
      label: 'Home',
      icon: homeOutline,
    },
    {
      id: 'antrian' as TabName,
      label: 'Antrian',
      icon: timeOutline,
    },
    {
      id: 'riwayat' as TabName,
      label: 'Riwayat',
      icon: documentTextOutline,
    },
  ];

  return (
    <IonFooter className="bottom-nav-footer">
      <IonToolbar className="bottom-nav-toolbar">
        {tabs.map((tab) => (
          <IonButton
            key={tab.id}
            fill="clear"
            className={activeTab === tab.id ? 'nav-active' : 'nav-item'}
            onClick={() => onTabChange(tab.id)}
          >
            <div className="nav-content">
              <IonIcon icon={tab.icon} />
              <span>{tab.label}</span>
            </div>
          </IonButton>
        ))}
      </IonToolbar>
    </IonFooter>
  );
};

export default BottomNav;
