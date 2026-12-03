import streamlit as st
import sqlite3
import hashlib
import secrets
from pathlib import Path
from datetime import datetime, date

APP_DIR = Path(__file__).parent
DB_PATH = APP_DIR / "campus_ops.db"

st.set_page_config(page_title="Campus Operations & Student Services", page_icon="🎓", layout="wide")

# ---------- Database ----------
def db():
    conn = sqlite3.connect(DB_PATH, check_same_thread=False)
    conn.row_factory = sqlite3.Row
    return conn

def hash_password(password, salt=None):
    salt = salt or secrets.token_hex(16)
    digest = hashlib.pbkdf2_hmac("sha256", password.encode(), salt.encode(), 120_000).hex()
    return f"{salt}${digest}"

def verify_password(password, stored):
    try:
        salt, digest = stored.split("$", 1)
        return secrets.compare_digest(hash_password(password, salt).split("$", 1)[1], digest)
    except Exception:
        return False

def init_db():
    with db() as con:
        con.executescript("""
        CREATE TABLE IF NOT EXISTS users(
            id INTEGER PRIMARY KEY AUTOINCREMENT, username TEXT UNIQUE NOT NULL,
            password_hash TEXT NOT NULL, full_name TEXT NOT NULL,
            role TEXT NOT NULL DEFAULT 'Student', email TEXT DEFAULT '',
            active INTEGER NOT NULL DEFAULT 1, created_at TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS service_requests(
            id INTEGER PRIMARY KEY AUTOINCREMENT, requester TEXT NOT NULL,
            service_type TEXT NOT NULL, details TEXT NOT NULL,
            status TEXT NOT NULL DEFAULT 'Pending', submitted_at TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS campus_issues(
            id INTEGER PRIMARY KEY AUTOINCREMENT, reporter TEXT NOT NULL,
            location TEXT NOT NULL, category TEXT NOT NULL, description TEXT NOT NULL,
            priority TEXT NOT NULL DEFAULT 'Normal', status TEXT NOT NULL DEFAULT 'Open',
            reported_at TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS announcements(
            id INTEGER PRIMARY KEY AUTOINCREMENT, title TEXT NOT NULL,
            body TEXT NOT NULL, audience TEXT NOT NULL DEFAULT 'Everyone',
            posted_by TEXT NOT NULL, posted_at TEXT NOT NULL
        );
        """)
        admin = con.execute("SELECT id FROM users WHERE username='admin'").fetchone()
        if not admin:
            con.execute(
                "INSERT INTO users(username,password_hash,full_name,role,email,active,created_at) VALUES(?,?,?,?,?,?,?)",
                ("admin", hash_password("Admin123!"), "System Administrator", "Admin", "admin@example.edu", 1, datetime.now().isoformat(timespec="minutes"))
            )
        count = con.execute("SELECT COUNT(*) FROM announcements").fetchone()[0]
        if count == 0:
            samples = [
                ("Welcome to Campus Operations", "Use this portal to submit student service requests and report campus concerns.", "Everyone", "admin"),
                ("Library Schedule", "Please check the library notice board for updated opening hours during examination week.", "Students", "admin"),
                ("Campus Clean-up Drive", "Volunteers are welcome. Contact the Student Affairs Office for details.", "Everyone", "admin")
            ]
            con.executemany("INSERT INTO announcements(title,body,audience,posted_by,posted_at) VALUES(?,?,?,?,?)",
                            [(t,b,a,p,datetime.now().isoformat(timespec="minutes")) for t,b,a,p in samples])

init_db()

# ---------- Styling ----------
st.markdown("""
<style>
.block-container { padding-top:1.35rem; padding-bottom:2.4rem; max-width:1500px; }
[data-testid="stAppViewContainer"] {
 background:radial-gradient(circle at 8% 2%,rgba(36,99,166,.13),transparent 28%),
 radial-gradient(circle at 95% 10%,rgba(22,166,161,.10),transparent 25%); }
.hero { background:linear-gradient(120deg,#12233f 0%,#20558e 58%,#168f91 100%);
 color:#fff; padding:1.8rem 2rem; border-radius:22px; margin:0 0 1.25rem 0;
 box-shadow:0 12px 30px rgba(16,44,78,.18); position:relative; overflow:hidden; }
.hero:after { content:""; position:absolute; width:220px; height:220px; right:-60px; top:-95px;
 border:1px solid rgba(255,255,255,.18); border-radius:50%;
 box-shadow:0 0 0 28px rgba(255,255,255,.04),0 0 0 58px rgba(255,255,255,.035); }
.hero h1 { color:#fff !important; margin:0 0 .4rem 0; font-size:clamp(1.65rem,3vw,2.35rem); font-weight:800; }
.hero p { color:#e5f1ff !important; margin:0; font-size:1rem; }
.metric-card { background:linear-gradient(145deg,rgba(42,103,163,.13),rgba(22,166,161,.08));
 border:1px solid rgba(100,145,185,.28); border-radius:18px; padding:1.15rem 1.2rem;
 min-height:112px; box-shadow:0 6px 18px rgba(20,55,90,.06); }
.metric-label { color:inherit; opacity:.75; font-size:.86rem; font-weight:600; }
.metric-value { color:inherit; font-size:2rem; font-weight:850; margin-top:.2rem; }
.section-title { color:inherit; font-size:1.18rem; font-weight:800; margin:.35rem 0 .85rem 0; }
.login-panel { padding:1.25rem 1.35rem; border:1px solid rgba(120,150,180,.28);
 border-radius:18px; background:rgba(128,155,185,.08); }
div[data-testid="stSidebar"] { border-right:1px solid rgba(120,150,180,.2); }
.stButton>button,.stFormSubmitButton>button { border-radius:11px; font-weight:650; min-height:2.65rem; }
.stTextInput input,.stTextArea textarea,.stSelectbox div[data-baseweb="select"] { border-radius:10px; }
div[data-testid="stVerticalBlockBorderWrapper"] { border-radius:15px; }
[data-testid="stMetric"] { background:rgba(100,145,185,.09); padding:14px; border-radius:14px; }
</style>
""", unsafe_allow_html=True)

def query(sql, params=()):
    with db() as con:
        return con.execute(sql, params).fetchall()

def execute(sql, params=()):
    with db() as con:
        con.execute(sql, params)

def now():
    return datetime.now().isoformat(timespec="minutes")

def logged_in():
    return bool(st.session_state.get("user"))

def require_role(*roles):
    return st.session_state.user["role"] in roles

def login_screen():
    st.markdown(
        '<div class="hero"><h1>🎓 Campus Operations & Student Services</h1>'
        '<p>One campus. One portal. Easier student services and smarter campus operations.</p></div>',
        unsafe_allow_html=True
    )
    intro, access = st.columns([1.05, 1], gap="large")
    with intro:
        st.markdown("### Your campus, connected.")
        st.write("Access student support, follow your requests, report campus concerns, and stay updated with official announcements.")
        st.markdown("#### What you can do")
        for item in ["🧾 Request certificates and student assistance",
                     "🏫 Report maintenance and campus concerns",
                     "📢 Read campus announcements",
                     "📍 Track the progress of your submissions"]:
            st.write(item)
        st.info("**Admin demo account**  \\nUsername: `admin`  \\nPassword: `Admin123!`")
        st.caption("For demonstration only. Change the demo password before public use.")
    with access:
        st.markdown('<div class="login-panel">', unsafe_allow_html=True)
        login_tab, register_tab = st.tabs(["🔐 Sign in", "✨ Student registration"])
        with login_tab:
            st.subheader("Welcome back")
            with st.form("login_form"):
                username = st.text_input("Username", placeholder="Enter your username")
                password = st.text_input("Password", type="password", placeholder="Enter your password")
                submitted = st.form_submit_button("Sign in to portal", use_container_width=True, type="primary")
            if submitted:
                user = query("SELECT * FROM users WHERE username=? AND active=1", (username.strip(),))
                if user and verify_password(password, user[0]["password_hash"]):
                    st.session_state.user = dict(user[0])
                    st.rerun()
                else:
                    st.error("Invalid username/password, or this account is inactive.")
        with register_tab:
            st.subheader("Create your student account")
            st.caption("Registration is open for student accounts. Staff and Admin accounts must be created by an administrator.")
            with st.form("student_registration"):
                reg_name = st.text_input("Full name", placeholder="e.g. Juan Dela Cruz")
                reg_email = st.text_input("School email", placeholder="name@school.edu")
                reg_username = st.text_input("Create username", placeholder="Choose a username")
                reg_password = st.text_input("Create password", type="password", placeholder="At least 8 characters")
                reg_confirm = st.text_input("Confirm password", type="password")
                register = st.form_submit_button("Create student account", use_container_width=True, type="primary")
            if register:
                if not all([reg_name.strip(), reg_email.strip(), reg_username.strip(), reg_password, reg_confirm]):
                    st.error("Please complete all fields.")
                elif len(reg_password) < 8:
                    st.error("Password must contain at least 8 characters.")
                elif reg_password != reg_confirm:
                    st.error("Passwords do not match.")
                else:
                    try:
                        execute(
                            "INSERT INTO users(username,password_hash,full_name,role,email,active,created_at) VALUES(?,?,?,?,?,?,?)",
                            (reg_username.strip(), hash_password(reg_password), reg_name.strip(), "Student",
                             reg_email.strip(), 1, now())
                        )
                        st.success("Student account created! You can now sign in using your new username and password.")
                    except sqlite3.IntegrityError:
                        st.error("That username is already taken. Please choose another one.")
        st.markdown('</div>', unsafe_allow_html=True)

if not logged_in():
    login_screen()
    st.stop()

user = st.session_state.user
with st.sidebar:
    st.markdown("## 🎓 Campus Connect")
    st.caption("OPERATIONS • SERVICES • COMMUNITY")
    st.caption(f"Signed in as **{user['full_name']}**")
    st.caption(f"Role: {user['role']}")
    st.divider()
    pages = ["Dashboard", "Student Services", "Campus Operations", "Announcements"]
    if require_role("Admin", "Staff"):
        pages.append("User Management")
    page = st.radio("Navigate", pages, label_visibility="collapsed")
    st.divider()
    if st.button("Log out", use_container_width=True):
        st.session_state.pop("user", None)
        st.rerun()

# ---------- Dashboard ----------
if page == "Dashboard":
    st.markdown(f'<div class="hero"><h1>Good day, {user["full_name"].split()[0]}!</h1><p>Here is the latest overview of campus services and operations.</p></div>', unsafe_allow_html=True)
    sr = query("SELECT COUNT(*) n FROM service_requests")[0]["n"]
    pending = query("SELECT COUNT(*) n FROM service_requests WHERE status='Pending'")[0]["n"]
    issues = query("SELECT COUNT(*) n FROM campus_issues")[0]["n"]
    open_issues = query("SELECT COUNT(*) n FROM campus_issues WHERE status IN ('Open','In Progress')")[0]["n"]
    cols = st.columns(4)
    metrics = [("Service requests", sr), ("Pending requests", pending), ("Campus reports", issues), ("Open reports", open_issues)]
    for col, (label, value) in zip(cols, metrics):
        with col:
            st.markdown(f'<div class="metric-card"><div class="metric-label">{label}</div><div class="metric-value">{value}</div></div>', unsafe_allow_html=True)
    st.write("")
    left, right = st.columns([1.2,1])
    with left:
        st.markdown('<div class="section-title">Recent service requests</div>', unsafe_allow_html=True)
        rows = query("SELECT id,service_type,status,submitted_at FROM service_requests ORDER BY id DESC LIMIT 5")
        if rows:
            st.dataframe([dict(r) for r in rows], use_container_width=True, hide_index=True)
        else:
            st.info("No service requests have been submitted yet.")
    with right:
        st.markdown('<div class="section-title">Latest announcements</div>', unsafe_allow_html=True)
        for a in query("SELECT title,body,posted_at FROM announcements ORDER BY id DESC LIMIT 3"):
            with st.container(border=True):
                st.markdown(f"**{a['title']}**")
                st.write(a["body"])
                st.caption(a["posted_at"])

# ---------- Student Services ----------
elif page == "Student Services":
    st.title("🧑‍🎓 Student Services")
    st.write("Submit and track requests for common student support services.")
    with st.form("service_request"):
        service_type = st.selectbox("Service type", ["Certificate / Document Request", "Enrollment Concern", "Scholarship / Financial Aid", "Guidance / Counseling Referral", "ID Replacement", "Other"])
        details = st.text_area("Request details", placeholder="Describe what you need and include relevant details.")
        submit = st.form_submit_button("Submit request", type="primary")
    if submit:
        if not details.strip():
            st.error("Please provide request details.")
        else:
            execute("INSERT INTO service_requests(requester,service_type,details,status,submitted_at) VALUES(?,?,?,?,?)",
                    (user["username"], service_type, details.strip(), "Pending", now()))
            st.success("Request submitted successfully.")
            st.rerun()
    st.subheader("My requests")
    rows = query("SELECT id,service_type,details,status,submitted_at FROM service_requests WHERE requester=? ORDER BY id DESC", (user["username"],))
    if rows:
        st.dataframe([dict(r) for r in rows], use_container_width=True, hide_index=True)
    else:
        st.info("You have not submitted any requests yet.")
    if require_role("Admin", "Staff"):
        st.subheader("Manage requests")
        all_rows = query("SELECT id,requester,service_type,status,submitted_at FROM service_requests ORDER BY id DESC")
        if all_rows:
            st.dataframe([dict(r) for r in all_rows], use_container_width=True, hide_index=True)
            ids = [r["id"] for r in all_rows]
            chosen = st.selectbox("Request ID", ids, key="service_manage_id")
            status = st.selectbox("Update status", ["Pending", "In Progress", "Completed", "Rejected"], key="service_status")
            if st.button("Save request status"):
                execute("UPDATE service_requests SET status=? WHERE id=?", (status, chosen))
                st.success("Request status updated.")
                st.rerun()

# ---------- Campus Operations ----------
elif page == "Campus Operations":
    st.title("🏫 Campus Operations")
    st.write("Report facility, safety, cleanliness, or equipment concerns.")
    with st.form("campus_issue"):
        location = st.text_input("Campus location", placeholder="e.g., Library, Room 204, Main Gate")
        category = st.selectbox("Issue category", ["Facilities / Maintenance", "Cleaning / Sanitation", "Safety / Security", "IT / Equipment", "Accessibility", "Other"])
        priority = st.select_slider("Priority", options=["Low", "Normal", "High", "Urgent"], value="Normal")
        description = st.text_area("Describe the issue")
        submit_issue = st.form_submit_button("Submit campus report", type="primary")
    if submit_issue:
        if not location.strip() or not description.strip():
            st.error("Please complete the location and description.")
        else:
            execute("INSERT INTO campus_issues(reporter,location,category,description,priority,status,reported_at) VALUES(?,?,?,?,?,?,?)",
                    (user["username"], location.strip(), category, description.strip(), priority, "Open", now()))
            st.success("Campus report submitted.")
            st.rerun()
    st.subheader("Campus reports")
    if require_role("Admin", "Staff"):
        rows = query("SELECT id,reporter,location,category,priority,status,reported_at FROM campus_issues ORDER BY id DESC")
    else:
        rows = query("SELECT id,reporter,location,category,priority,status,reported_at FROM campus_issues WHERE reporter=? ORDER BY id DESC", (user["username"],))
    if rows:
        st.dataframe([dict(r) for r in rows], use_container_width=True, hide_index=True)
    else:
        st.info("No campus reports to display.")
    if require_role("Admin", "Staff") and rows:
        chosen_issue = st.selectbox("Report ID to update", [r["id"] for r in rows])
        issue_status = st.selectbox("New status", ["Open", "In Progress", "Resolved", "Closed"])
        if st.button("Update campus report"):
            execute("UPDATE campus_issues SET status=? WHERE id=?", (issue_status, chosen_issue))
            st.success("Campus report updated.")
            st.rerun()

# ---------- Announcements ----------
elif page == "Announcements":
    st.title("📢 Announcements")
    if require_role("Admin", "Staff"):
        with st.expander("＋ Post an announcement"):
            with st.form("post_announcement"):
                title = st.text_input("Title")
                body = st.text_area("Announcement")
                audience = st.selectbox("Audience", ["Everyone", "Students", "Staff"])
                post = st.form_submit_button("Publish", type="primary")
            if post:
                if title.strip() and body.strip():
                    execute("INSERT INTO announcements(title,body,audience,posted_by,posted_at) VALUES(?,?,?,?,?)",
                            (title.strip(), body.strip(), audience, user["username"], now()))
                    st.success("Announcement published.")
                    st.rerun()
                else:
                    st.error("Enter both a title and announcement.")
    audience_role = "Students" if user["role"] == "Student" else user["role"]
    announcements = query("SELECT * FROM announcements WHERE audience IN ('Everyone',?) ORDER BY id DESC", (audience_role,))
    for a in announcements:
        with st.container(border=True):
            st.markdown(f"### {a['title']}")
            st.write(a["body"])
            st.caption(f"{a['audience']} · Posted by {a['posted_by']} · {a['posted_at']}")

# ---------- User Management ----------
elif page == "User Management":
    st.title("👥 User Management")
    if user["role"] != "Admin":
        st.warning("Only administrators can manage user accounts.")
        st.stop()
    with st.expander("＋ Create user"):
        with st.form("create_user"):
            new_username = st.text_input("Username", key="new_username")
            full_name = st.text_input("Full name", key="new_fullname")
            email = st.text_input("Email", key="new_email")
            role = st.selectbox("Role", ["Student", "Staff", "Admin"], key="new_role")
            new_password = st.text_input("Temporary password", type="password", key="new_password")
            create = st.form_submit_button("Create account", type="primary")
        if create:
            if not new_username.strip() or not full_name.strip() or len(new_password) < 8:
                st.error("Username and full name are required. Password must be at least 8 characters.")
            else:
                try:
                    execute("INSERT INTO users(username,password_hash,full_name,role,email,active,created_at) VALUES(?,?,?,?,?,?,?)",
                            (new_username.strip(), hash_password(new_password), full_name.strip(), role, email.strip(), 1, now()))
                    st.success("User account created.")
                    st.rerun()
                except sqlite3.IntegrityError:
                    st.error("That username already exists.")
    users = query("SELECT id,username,full_name,role,email,active,created_at FROM users ORDER BY id")
    st.dataframe([dict(r) for r in users], use_container_width=True, hide_index=True)
    st.subheader("Activate / deactivate account")
    user_ids = [r["id"] for r in users]
    selected_user = st.selectbox("User ID", user_ids)
    active_value = st.selectbox("Account status", ["Active", "Inactive"])
    if st.button("Save account status"):
        if selected_user == user["id"] and active_value == "Inactive":
            st.error("You cannot deactivate your currently signed-in account.")
        else:
            execute("UPDATE users SET active=? WHERE id=?", (1 if active_value == "Active" else 0, selected_user))
            st.success("Account status updated.")
            st.rerun()

st.sidebar.caption("Campus Portal · Demo build")
