import HomeController from './HomeController'
import AuthController from './AuthController'
import EventDisplayController from './EventDisplayController'
import PlayerController from './PlayerController'
import EventController from './EventController'
import CourtController from './CourtController'
import EventPlayerController from './EventPlayerController'
import EventSettingController from './EventSettingController'
import EventGameController from './EventGameController'
import EventLeaderboardController from './EventLeaderboardController'

const Controllers = {
    HomeController: Object.assign(HomeController, HomeController),
    AuthController: Object.assign(AuthController, AuthController),
    EventDisplayController: Object.assign(EventDisplayController, EventDisplayController),
    PlayerController: Object.assign(PlayerController, PlayerController),
    EventController: Object.assign(EventController, EventController),
    CourtController: Object.assign(CourtController, CourtController),
    EventPlayerController: Object.assign(EventPlayerController, EventPlayerController),
    EventSettingController: Object.assign(EventSettingController, EventSettingController),
    EventGameController: Object.assign(EventGameController, EventGameController),
    EventLeaderboardController: Object.assign(EventLeaderboardController, EventLeaderboardController),
}

export default Controllers